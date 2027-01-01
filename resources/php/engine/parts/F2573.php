<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2573 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F2574::run(($l3 + 4) & 0xFFFFFFFF, $l1, $l2);
$l4 = ((__shru64($l0, 32)) & 0xFFFFFFFF);
$l5 = ($l3 + 108) & 0xFFFFFFFF;
$l6 = ($l0 & 0xFFFFFFFF);
$l0 = 27;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l0 === 0);
if ($t0) { break 2; }
$t1 = __loadI32($l5);
$l6 = __rotl32(($l4 ^ $l6), 29);
$l4 = __rotl32(((($t1 ^ $l4) - $l6) & 0xFFFFFFFF), 8);
$l0 = __add64($l0, -1);
$l5 = ($l5 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 112) & 0xFFFFFFFF;
return ($l4 << (32 & 63)) | $l6;
}
}
