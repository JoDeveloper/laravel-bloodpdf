<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1013 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l4 + 16) & 0xFFFFFFFF;
$l3 = $l3 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B7; }
F549::run(($l4 + 8) & 0xFFFFFFFF, $l0);
if (((namespace\__loadI328U($l4 + 8)))) { goto B13; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 152) & 0xFFFFFFFF, $l5, 136);
if ((($l3 === 0))) { goto B18; }
$t4 = namespace\f74($l1, 136, 1724786551);
namespace\__copy($__bloodpdfEngineM, $t4, ($l4 + 152) & 0xFFFFFFFF, 136);
goto B13;
B18:
F172::run(($l4 + 152) & 0xFFFFFFFF);
B13:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
continue 1;
}
B7:
$__bloodpdfEngineG0 = ($l4 + 288) & 0xFFFFFFFF;
}
}
