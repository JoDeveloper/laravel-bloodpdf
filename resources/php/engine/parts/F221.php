<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F221 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\f182(($l3 + 8) & 0xFFFFFFFF, $l0, $l1);
$l2 = (namespace\f195(($l3 + 8) & 0xFFFFFFFF, $l2));
if ((((namespace\__loadI328U($l3 + 8)) < 2))) { goto B7; }
namespace\f178(($l3 + 8) & 0xFFFFFFFF);
B7:
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
return $l2;
}
}
