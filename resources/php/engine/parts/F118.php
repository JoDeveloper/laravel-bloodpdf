<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F118 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1348::run(($l3 + 8) & 0xFFFFFFFF, $l0, $l1);
if ((($l1 < 14))) { goto B7; }
$t1 = namespace\__loadI64($l0 + 32);
if ((!namespace\__ltu64(((($l1 + 4294967282) & 0xFFFFFFFF)), $t1))) { goto B7; }
$l1 = (namespace\__loadI3216U($l3 + 20));
$l4 = ($l1) ? ((float)$l1) : (1000.0);
if ((($l2 <= (0.0)))) { goto B16; }
$l2 = (namespace\__fdiv((\floor((($l2 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
B16:
$t5 = namespace\__loadI3216S($l3 + 24);
$l2 = (F1349::run($l2 * (1.3333333333333333), -((float)($t5 >= 0x80000000 ? $t5 - 0x100000000 : $t5)), $l4)) * (-0.75);
goto B6;
B7:
$t7 = namespace\__loadI3216S($l3 + 24);
$l2 = $l2 * (namespace\__fdiv(((float)($t7 >= 0x80000000 ? $t7 - 0x100000000 : $t7)), (1000.0)));
B6:
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
return $l2;
}
}
