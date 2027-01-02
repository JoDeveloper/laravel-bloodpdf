<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2217 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F2215::run(($l4 + 48) & 0xFFFFFFFF, $l0, $l1, $l2, $l3);
if ((((namespace\__loadI328U($l4 + 48)) !== 1))) { goto B7; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 8) & 0xFFFFFFFF, ($l4 + 56) & 0xFFFFFFFF, 40);
F1090::run(($l4 + 4) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
$l5 = ((namespace\__loadI6432U($l4 + 4)) << (8 & 63)) | 1;
goto B6;
B7:
$l5 = 0;
B6:
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
return $l5;
}
}
