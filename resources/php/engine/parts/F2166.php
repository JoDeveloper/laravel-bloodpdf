<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2166 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l10 = 0;
$l11 = 0;
$l10 = 4294967295;
do {
$t0 = __loadI64($l0 + 152);
$l11 = $t0;
$t1 = !__ltu64($l1, $l11);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 144);
$t3 = __loadI32((((($t2 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l10 = $t3;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = $l10;
$t4 = ($l1 === 4294967295);
if ($t4) { break 2; }
F2170::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9);
$l10 = 4294967295;
$t5 = !__ltu64($l1, $l11);
if ($t5) { continue 1; }
$t6 = __loadI32($l0 + 144);
$t7 = __loadI32((((($t6 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l10 = $t7;
continue 1;
}
} while (false);
}
}
