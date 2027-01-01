<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1609 {
public static function run($l0, $l1, $l2) {
do {
$t0 = $l1;
if ($t0) { break 1; }
$s0 = (int)(($l0 === $l2));
return $s0;
} while (false);
do {
do {
do {
do {
do {
$t1 = (int)((($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < ($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2)));
$l2 = ($l0 - $l2) & 0xFFFFFFFF;
$t2 = ($t1 !== ((int)((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < __s32(0)))));
if ($t2) { break 1; }
do {
$t3 = (($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < __s32(1));
if ($t3) { break 1; }
$t4 = (($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) > __s32(4294967295));
if ($t4) { break 3; }
break 6;
} while (false);
$t5 = (($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) >= __s32(1));
if ($t5) { break 5; }
$t6 = ($l2 === 2147483648);
if ($t6) { break 3; }
$t7 = ($l1 === 2147483648);
if ($t7) { break 4; }
$s0 = (int)(((__remu(((0 - $l2) & 0xFFFFFFFF), ((0 - $l1) & 0xFFFFFFFF))) === 0));
return $s0;
} while (false);
F45::run(1244961753, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$s0 = (int)(((__remu($l2, $l1)) === 0));
return $s0;
} while (false);
F45::run(1244961753, 36);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1244961753, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return 0;
}
}
