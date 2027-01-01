<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1080 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F889::run($l3, $l1, $l2);
if ((((namespace\__loadI328U($l3)) !== 1))) { goto B8; }
if ((((namespace\__loadI328U($l3 + 24)) !== 1))) { goto B8; }
$l4 = (namespace\__loadI64($l3 + 8));
$l5 = 1;
goto B7;
B8:
$l5 = 0;
$l4 = 0;
B7:
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
