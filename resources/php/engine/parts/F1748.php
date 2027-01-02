<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1748 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1340::run(($l3 + 8) & 0xFFFFFFFF, $l0, $l1);
$l1 = (namespace\__loadI3216S($l3 + 30));
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) >= namespace\__s32(1)))) { goto B7; }
$l4 = 0.5;
goto B6;
B7:
$l4 = namespace\__fdiv(((float)($l1 & 65535)), (1000.0));
B6:
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
return $l2 * $l4;
}
}
