<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F85 {
public static function run($l0) {
do {
$t0 = (((int)((($l0 & 7) === 0))) === 0);
if ($t0) { break 1; }
do {
$t1 = ($l0 === 0);
if ($t1) { break 1; }
F16::run(($l0 & 0xFFFFFFFF));
} while (false);
return;
} while (false);
F24::run(19, 0);
throw new \RuntimeException('wasm trap: unreachable');
}
}
