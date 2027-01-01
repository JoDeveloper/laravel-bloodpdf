<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1178 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0.0;
$l6 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F1209::run(($l4 + 8) & 0xFFFFFFFF, $l3);
$t0 = namespace\__loadI3216U($l3 + 3012);
namespace\__storeI328($l4 + 70, (F1270::run($l1, $l2, $t0)) & 1);
$l5 = 32767.0;
$t2 = namespace\__loadI328U($l3 + 3049);
$t3 = namespace\__loadF64($l3 + 2952);
$l6 = (F1256::run((F1352::run($l1, $l2, $t2, $t3)) * (2000.0)));
if ((($l6 > (32767.0)))) { goto B11; }
$l5 = 32767.0;
if ((($l6 != $l6))) { goto B11; }
$l5 = 32767.0;
if ((($l6 == (32767.0)))) { goto B11; }
$l5 = -32767.0;
if ((($l6 < (-32767.0)))) { goto B11; }
$l5 = $l6;
if ((($l6 != (-32767.0)))) { goto B11; }
$l5 = -32767.0;
B11:
namespace\__storeI3216($l4 + 58, (($l5 != $l5)) ? 0 : (namespace\__sat_s32((namespace\__fmin((namespace\__fmax($l5, (-32768.0))), (32767.0))))));
namespace\__copy($__bloodpdfEngineM, $l0, ($l4 + 8) & 0xFFFFFFFF, 72);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
