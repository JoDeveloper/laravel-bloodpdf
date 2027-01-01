<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1837 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
do {
do {
do {
$l8 = __add64($l4, $l6);
$t0 = __ltu64($l8, $l4);
if ($t0) { break 1; }
$l9 = 0;
$t1 = __ltu64($l2, $l8);
if ($t1) { break 5; }
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t2 = ($l10 !== $l5);
if ($t2) { break 1; }
$l9 = 1;
break 7;
} while (false);
$l8 = __add64($l3, $l10);
F20::run($l7, $l8, 0, $l2, 0);
$l10 = __add64($l10, 1);
$l11 = (int)(__ltu64($l8, $l3));
$t3 = __loadI64($l7 + 8);
$l12 = (int)(($t3 !== 0));
$t4 = __loadI64($l7);
$l13 = $t4;
$l8 = $l6;
$l14 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l8 === 0);
if ($t5) { continue 2; }
$t6 = $l11;
if ($t6) { break 4; }
$t7 = $l12;
if ($t7) { break 5; }
$l15 = __add64($l13, $l14);
$t8 = __ltu64($l15, $l13);
if ($t8) { break 6; }
do {
$t9 = !__ltu64($l15, $l1);
if ($t9) { break 1; }
$t10 = __loadI328U((($l0 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t11 = $t10;
if ($t11) { break 8; }
} while (false);
$l8 = __add64($l8, -1);
$l14 = __add64($l14, 1);
continue 1;
}
break;
}
} while (false);
F45::run(247092474, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(247092474, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(247092474, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(247092474, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l7 + 16) & 0xFFFFFFFF;
return $l9;
}
}
