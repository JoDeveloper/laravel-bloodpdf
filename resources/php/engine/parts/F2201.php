<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2201 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
namespace\f20($l1, $l0, 0, 10, 0);
$l2 = (namespace\__loadI64($l1));
$l3 = (namespace\__loadI64($l1 + 8));
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
return (($l0 === 4611686018427387904)) ? 2 : (namespace\__add64($l3, (((int)(namespace\__ltu64(9223372036854775801, $l2))))));
}
}
