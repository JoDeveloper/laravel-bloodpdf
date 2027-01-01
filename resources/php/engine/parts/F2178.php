<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2178 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F886::run(($l1 + 8) & 0xFFFFFFFF, $l0);
$l2 = 0;
if ((((namespace\__loadI328U($l1 + 8)) !== 1))) { goto B8; }
$l3 = (namespace\__loadF64($l1 + 16));
if (((((namespace\__loadI328U($l1 + 24)) & 1) === 0))) { goto B14; }
$l3 = (namespace\__fdiv($l3, (100.0))) * (255.0);
B14:
$l2 = (((F1674::run($l3)) & 255) << (8 & 63)) | 1;
B8:
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l2;
}
}
