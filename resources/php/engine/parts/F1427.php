<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1427 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l5 = $l4 & 1;
$l4 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t0 = !(($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = ($l4 === 0);
if ($t1) { break 1; }
do {
do {
$t2 = ($l5 === 0);
if ($t2) { break 1; }
$t3 = !(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t3) { break 5; }
$t4 = __loadI328U((($l0 + (__mul32((($l2 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF));
$t5 = ($t4 + 4294967289) & 0xFFFFFFFF;
if ($t5 === 0) { break 2; } elseif ($t5 === 1) { break 6; } else { break 8; }
} while (false);
$t6 = (($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t6) { break 3; }
F48::run(538424960, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t7 = $l4;
if ($t7) { break 6; }
F45::run(538424960, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$s0 = $l2;
return $s0;
} while (false);
$t8 = __loadI328U((($l0 + (__mul32((($l2 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF));
$t9 = ($t8 + 4294967291) & 0xFFFFFFFF;
if ($t9 === 0) { break 3; } elseif ($t9 === 1) { break 2; } else { break 4; }
} while (false);
F48::run(538424960, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t10 = $l4;
if ($t10) { break 1; }
F45::run(538424960, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = __add64($l2, (((int)(($l4 !== 0)))));
continue 1;
}
return $s0;
}
}
