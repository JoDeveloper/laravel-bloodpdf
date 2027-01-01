"""Keep the PHP opcodes for the PDF engine small when OPcache is disabled."""
from base64 import b64decode
from collections import Counter
import re


def initialize_memory(init):
    # Build the static data and trailing zeros first. Padding it on the left
    # allocates linear memory once, even when a warm process starts another PDF.
    pattern = (
        r'^\$__bloodpdfEngineM = str_repeat\("\\0", (\d+) \* 65536 \+ 8\); '
        r'(global \$__bloodpdfEngineN; \$__bloodpdfEngineN = \1 \* 65536;)\n'
        r"\$__bloodpdfEngineM = substr_replace\(\$__bloodpdfEngineM, "
        r"base64_decode\('([A-Za-z0-9+/=]+)'\), (\d+), (\d+)\);$"
    )

    def replace(match):
        pages, size, data, offset, length = match.groups()
        total = int(pages) * 65536 + 8
        tail = total - int(offset) - int(length)
        if tail < 0 or len(b64decode(data, validate=True)) != int(length):
            raise ValueError("Unexpected initial memory segment")
        return (f"{size}\n$__bloodpdfEngineM = \\str_pad(base64_decode('{data}')"
                rf' . str_repeat("\0", {tail}), {total}, "\0", \STR_PAD_LEFT);')

    return re.sub(pattern, replace, init, count=1, flags=re.M)


def common_functions(body, functions):
    # Refer to small, widely called functions directly. This avoids encoding
    # a class and method at every call site. Larger functions stay lazy.
    calls = Counter(re.findall(r"\bf(\d+)\(", body))
    return {m[1] for part in functions if len(part) <= 3072
            if (m := re.match(r"function f(\d+)\(", part)) and calls[m[1]] > 64}


helpers = r"""
function __trap(): never { throw new \RuntimeException('wasm trap: unreachable'); }
function __zero24($p) {
    __storeI64($p + 16, 0);
    __storeI64($p + 8, 0);
    __storeI64($p, 0);
}
function __store24($p, $high, $middle, $low) {
    __storeI64($p + 16, $high);
    __storeI64($p + 8, $middle);
    __storeI32($p + 4, 0);
    __storeI32($p, $low);
}
"""


def share_stores(body):
    # Two common 24-byte writes. Only accept locals or literals, and keep
    # the order and individual bounds checks, including for partial failures.
    value = r"(\$[lt]\d+|\d+)"
    pair = (rf"^__storeI64\((\$[lt]\d+) \+ (\d+), {value}\);\n"
            rf"__storeI64\(\1 \+ (\d+), {value}\);\n")
    record = rf"__storeI32\(\1 \+ (\d+), 0\);\n__storeI32\(\1(?: \+ (\d+))?, {value}\);"
    zero = r"__storeI64\(\1(?: \+ (\d+))?, 0\);"

    def combine(match):
        base, high, x, middle, y, pad, low, z, start = match.groups()
        offset = int(start or low or 0)
        if int(high) != offset + 16 or int(middle) != offset + 8:
            return match[0]
        address = f"{base} + {offset}" if offset else base
        if pad is not None and int(pad) == offset + 4:
            return f"__store24({address}, {x}, {y}, {z});"
        if pad is None and x == y == "0":
            return f"__zero24({address});"
        return match[0]

    return re.sub(pair + f"(?:{record}|{zero})", combine, body, flags=re.M)


# The first operand is evaluated unconditionally. Never move a load into
# the second arm of a short-circuit expression or across another call.
first_operand = re.compile(
    r"(?:if |return |\$[lts]\d+ = |__store\w+\(\$[lt]\d+(?: \+ \d+)?, )?"
    r"(?:[(!~ ]|__\w+\(|F\d+::run\(|\\\w+\(|\(int\))*"
)


def fold_temporaries(body):
    uses = Counter(re.findall(r"\$t\d+\b", body))
    lines = body.splitlines(keepends=True)
    for i in range(len(lines) - 1):
        assignment = re.fullmatch(r"(\$t\d+) = ([^;\n]+);\n", lines[i])
        if not assignment or uses[assignment[1]] != 2:
            continue
        name, value = assignment.groups()
        following = lines[i + 1]
        use = re.search(re.escape(name) + r"\b", following)
        if use and use.start() and first_operand.fullmatch(following[:use.start()]):
            lines[i] = ""
            lines[i + 1] = following[:use.start()] + "(" + value + ")" + following[use.end():]
    return "".join(lines)


def drop_overwritten_defaults(body):
    # Wasm locals start at zero. Elide the initializer only when the very
    # first access is an unconditional assignment in the entry block.
    pending = {}
    lines = body.splitlines()
    initial = True
    for i, line in enumerate(lines):
        if line.startswith("global "):
            continue
        zero = re.fullmatch(r"(\$l\d+) = (?:0|0\.0);", line)
        if initial and zero:
            pending.setdefault(zero[1], i)
            continue
        initial = False
        if not pending:
            break
        if line == "do {":
            continue
        assignment = re.fullmatch(r"(\$\w+) = ([^;]+);", line)
        if not assignment:
            break
        for name in re.findall(r"\$l\d+\b", assignment[2]):
            pending.pop(name, None)
        if assignment[1] in pending:
            lines[pending.pop(assignment[1])] = ""
    return "\n".join(filter(None, lines))


def flatten_blocks(body):
    # Wasm blocks aren't loops. The translator represents each as a one-shot
    # do/while, which costs PHP a conditional jump even on fall-through.
    # Keep real loops and their deadline checks intact. Only handle the
    # translator's simple block grammar, leaving custom control flow alone.
    stack = []
    lines = []

    def branch(match):
        depth = int(match[2])
        target = stack[-depth]
        if match[1] == "continue":
            if target is not None:
                raise ValueError("Unexpected continue to a non-loop Wasm block")
            return f"continue {stack[-depth:].count(None)};"
        if target is None:
            raise ValueError("Unexpected break to a Wasm loop")
        return f"goto B{target};"

    for i, line in enumerate(body.splitlines()):
        if line == "do {":
            stack.append(i)
            continue
        if line == "} while (false);":
            if not stack or stack[-1] is None:
                return body
            line = f"B{stack.pop()}:"
        elif line == "while (true) {":
            stack.append(None)
        elif line == "}" and stack:
            if stack.pop() is not None:
                return body
        elif line.count("{") != line.count("}"):
            if line != "}" or i != body.count("\n"):
                return body
        elif "break " in line or "continue " in line:
            line = re.sub(r"\b(break|continue) (\d+);", branch, line)
        lines.append(line)
    return body if stack else "\n".join(lines)


def compact(body):
    body = flatten_blocks(drop_overwritten_defaults(body))
    body = fold_temporaries(share_stores(body))
    body = body.replace(r"throw new \RuntimeException('wasm trap: unreachable');", "__trap();")
    memory = "global $__bloodpdfEngineM, $__bloodpdfEngineN;\n"
    if not re.search(r"\$__bloodpdfEngine[MN]\b", body.replace(memory, "")):
        body = body.replace(memory, "")
    # Resolve generated helpers directly without PHP's global fallback.
    return re.sub(r"(?<![\w\\])__(\w+)\(", r"namespace\\__\1(", body)
