<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2576 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F2577::run(($l3 + 4) & 0xFFFFFFFF, $l1, $l2);
$l4 = (((($l0 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l5 = ($l3 + 108) & 0xFFFFFFFF;
$l6 = ($l0 & 0xFFFFFFFF);
$l0 = 27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l0 === 0))) { goto B13; }
$t1 = namespace\__loadI32($l5);
$l6 = namespace\__rotl32(($l4 ^ $l6), 29);
$l4 = namespace\__rotl32(((($t1 ^ $l4) - $l6) & 0xFFFFFFFF), 8);
$l0 = (\is_int($v64 = $l0 + -1) ? $v64 : namespace\__add64($l0, -1));
$l5 = ($l5 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
B13:
$__bloodpdfEngineG0 = ($l3 + 112) & 0xFFFFFFFF;
return ($l4 << (32 & 63)) | $l6;
}
}
