<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1051 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = ($l3 + 16) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B6; }
F538::run(($l3 + 8) & 0xFFFFFFFF, $l0);
if (((namespace\__loadI328U($l3 + 8)))) { goto B12; }
namespace\__copy($__bloodpdfEngineM, ($l3 + 152) & 0xFFFFFFFF, $l4, 136);
$t3 = namespace\f69($l1, 136, 1724786551);
namespace\__copy($__bloodpdfEngineM, $t3, ($l3 + 152) & 0xFFFFFFFF, 136);
B12:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
continue 1;
}
B6:
$__bloodpdfEngineG0 = ($l3 + 288) & 0xFFFFFFFF;
}
}
