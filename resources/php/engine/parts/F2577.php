<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2577 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = 0;
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$l5 = ((($l4 + 4) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
__fill($__bloodpdfEngineM, $l5, 0, 104);
$l6 = ($l1 & 0xFFFFFFFF);
__storeI32($l4 + 4, $l6);
$l7 = (((($l2 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l8 = (((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l9 = ($l2 & 0xFFFFFFFF);
$l1 = 26;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = $l9;
$l9 = $l7;
$t0 = ($l1 === 0);
if ($t0) { break 2; }
$l7 = (((__rotl32($l8, 24)) + $l6) & 0xFFFFFFFF) ^ $l3;
$l6 = $l7 ^ (__rotl32($l6, 3));
__storeI32($l5, $l6);
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l8 = $l10;
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l4 + 4) & 0xFFFFFFFF, 108);
}
}
