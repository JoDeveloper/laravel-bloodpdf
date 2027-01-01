<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F854 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (((namespace\__loadI328U($l0)))) { goto B5; }
$l0 = (int)(((namespace\__loadI328U($l1)) === 0));
goto B4;
B5:
namespace\__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF, 56);
$l0 = 0;
if ((((namespace\__loadI328U($l1)) === 0))) { goto B4; }
$l0 = (F853::run(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF));
B4:
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
return $l0;
}
}
