<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1348 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
$l4 = (namespace\__loadI64($l0 + 16));
$t1 = namespace\__loadI64($l0 + 8);
if ((!namespace\__ltu64($l1, ((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t1)))) { goto B6; }
F158::run($l2, $l0, $l1);
$l0 = (namespace\__loadI32($l2));
if ((($l0 < 33))) { goto B6; }
$l5 = ($l0 + 4294967263) & 0xFFFFFFFF;
if ((($l5 > 30))) { goto B17; }
if ((((1 << ($l5 & 31)) & 0xFFFFFFFF) & 1174415617)) { goto B6; }
B17:
if ((($l0 === 93))) { goto B6; }
if ((($l0 === 160))) { goto B6; }
if ((($l0 === 8212))) { goto B6; }
if ((($l0 === 8288))) { goto B6; }
if (((F162::run($l0)) & 1)) { goto B6; }
$l3 = (F80::run($l0)) ^ 1;
B6:
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
}
}
