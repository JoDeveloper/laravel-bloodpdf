<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F908 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$l3 = $l1 & 255;
$t0 = ($l3 === 0);
if ($t0) { break 1; }
do {
$t1 = ($l3 !== 255);
if ($t1) { break 1; }
F99::run($l0, 49);
break 3;
} while (false);
__storeI3216($l2 + 11, 11824);
$l1 = __divu((((__mul32(($l1 & 255), 1000)) + 127) & 0xFFFFFFFF), 255);
__storeI328($l2 + 13, ((__divu($l1, 100)) + 48) & 0xFFFFFFFF);
$l3 = __divu($l1, 10);
$l1 = ((__mul32($l3, 4294967286)) + $l1) & 0xFFFFFFFF;
__storeI328($l2 + 15, $l1 | 48);
$l3 = __remu(($l3 & 255), 10);
__storeI328($l2 + 14, $l3 | 48);
F212::run($l0, ($l2 + 11) & 0xFFFFFFFF, ($l1 & 65535) ? 5 : (($l3) ? 4 : 3));
break 2;
} while (false);
F99::run($l0, 48);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
}
}
