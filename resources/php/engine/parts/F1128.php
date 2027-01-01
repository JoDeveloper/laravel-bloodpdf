<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1128 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F1159::run(($l4 + 8) & 0xFFFFFFFF, $l3);
$t0 = __loadI3216U($l3 + 3012);
$t1 = F1224::run($l1, $l2, $t0);
__storeI328($l4 + 70, $t1 & 1);
$t2 = __loadI328U($l3 + 3049);
$t3 = __loadF64($l3 + 2952);
$t4 = F1306::run($l1, $l2, $t2, $t3);
$t5 = F1210::run($t4 * (2000.0));
$t6 = F157::run(32767.0, $t5);
$t7 = F152::run(-32767.0, $t6);
$l5 = $t7;
__storeI3216($l4 + 58, (($l5 != $l5)) ? 0 : (__sat_s32((__fmin((__fmax($l5, (-32768.0))), (32767.0))))));
__copy($__bloodpdfEngineM, $l0, ($l4 + 8) & 0xFFFFFFFF, 72);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
