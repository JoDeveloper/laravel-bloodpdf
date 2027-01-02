<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2692 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = 0;
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$l5 = ((($l4 + 4) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
namespace\__fill($__bloodpdfEngineM, $l5, 0, 104);
$l6 = ($l1 & 0xFFFFFFFF);
namespace\__storeI32($l4 + 4, $l6);
$l7 = (((($l2 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l8 = (((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l9 = ($l2 & 0xFFFFFFFF);
$l1 = 26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = $l9;
$l9 = $l7;
if ((($l1 === 0))) { goto B19; }
$l7 = (((namespace\__rotl32($l8, 24)) + $l6) & 0xFFFFFFFF) ^ $l3;
$l6 = $l7 ^ (namespace\__rotl32($l6, 3));
namespace\__storeI32($l5, $l6);
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l8 = $l10;
continue 1;
}
B19:
namespace\__copy($__bloodpdfEngineM, $l0, ($l4 + 4) & 0xFFFFFFFF, 108);
}
}
