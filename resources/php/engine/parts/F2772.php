<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2772 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((namespace\__ltu64(4363988038922010623, $l2))) { goto B5; }
$l0 = 1.0;
goto B4;
B5:
if ((namespace\__ltu64($l2, 9218868437227405313))) { goto B11; }
$l0 = \unpack('e', \pack('q', ($l1 | 2251799813685248)))[1];
goto B4;
B11:
if ((($l1 < 0))) { goto B18; }
if ((!namespace\__ltu64(4649454530587146735, $l2))) { goto B17; }
$l0 = INF;
goto B4;
B18:
if ((!namespace\__ltu64(4649765476928139345, $l2))) { goto B17; }
$l0 = 0.0;
goto B4;
B17:
F2773::run($l3, $l0);
$t5 = namespace\__loadI64($l3 + 8);
$t6 = namespace\__loadF64($l3);
$l0 = (F2774::run(namespace\__shru64((namespace\__add64($t5, -4816599801472675840)), 6), $t6));
B4:
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
return $l0;
}
}
