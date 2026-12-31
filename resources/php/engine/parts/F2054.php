<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2054 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l16 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l16;
F2172::run(($l16 + 16) & 0xFFFFFFFF, ((__mul32(($l0 & 255), 10)) + ($l1 & 255)) & 0xFFFFFFFF, ((__mul32(($l2 & 255), 10)) + ($l3 & 255)) & 0xFFFFFFFF, ((__mul32(($l4 & 255), 10)) + ($l5 & 255)) & 0xFFFFFFFF, ((__mul32(($l6 & 255), 10)) + ($l7 & 255)) & 0xFFFFFFFF, ((__mul32(($l8 & 255), 10)) + ($l9 & 255)) & 0xFFFFFFFF, ((__mul32(($l10 & 255), 10)) + ($l11 & 255)) & 0xFFFFFFFF, ((__mul32(($l12 & 255), 10)) + ($l13 & 255)) & 0xFFFFFFFF, ((__mul32(($l14 & 255), 10)) + ($l15 & 255)) & 0xFFFFFFFF, 100, 1, 100, 1, 100, 1, 100, 1);
$t0 = __loadI3216U($l16 + 16);
$t1 = __loadI3216U($l16 + 20);
$t2 = __loadI3216U($l16 + 24);
$t3 = __loadI3216U($l16 + 28);
F2172::run($l16, $t0, $t1, $t2, $t3, 0, 0, 0, 0, 10000, 1, 10000, 1, 0, 0, 0, 0);
$t4 = __loadI6432U($l16);
$l17 = $t4;
$t5 = __loadI6432U($l16 + 4);
$l18 = $t5;
$__bloodpdfEngineG0 = ($l16 + 32) & 0xFFFFFFFF;
return __add64($l18, (__mul64($l17, 100000000)));
}
}
