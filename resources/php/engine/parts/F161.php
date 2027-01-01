<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F161 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = 0;
if (((namespace\__loadI328U($l0)))) { goto B6; }
$l3 = (namespace\__loadI64((($l0 + 24) & 0xFFFFFFFF)));
$t3 = namespace\__loadI64((($l0 + 16) & 0xFFFFFFFF));
if (((((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t3) === 0))) { goto B6; }
F158::run($l1, ($l0 + 8) & 0xFFFFFFFF, 0);
$l0 = (namespace\__loadI32($l1));
if ((($l0 === 0))) { goto B6; }
if (((((F159::run($l0)) & 1) === 0))) { goto B6; }
$l2 = (F162::run($l0)) ^ 1;
B6:
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
}
}
