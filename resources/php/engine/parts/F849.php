<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F849 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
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
__storeI3216($l2 + 10, 11824);
$l1 = __divu((((__mul32(($l1 & 255), 10000)) + 127) & 0xFFFFFFFF), 255);
__storeI328($l2 + 12, ((__divu($l1, 1000)) + 48) & 0xFFFFFFFF);
$l3 = __divu($l1, 10);
$l4 = __remu($l3, 10);
__storeI328($l2 + 14, $l4 | 48);
$l3 = ((__mul32($l3, 4294967286)) + $l1) & 0xFFFFFFFF;
__storeI328($l2 + 15, $l3 | 48);
$l1 = __remu(((__divu($l1, 100)) & 255), 10);
__storeI328($l2 + 13, $l1 | 48);
F214::run($l0, ($l2 + 10) & 0xFFFFFFFF, ($l3 & 65535) ? 6 : (($l4) ? 5 : (($l1) ? 4 : 3)));
break 2;
} while (false);
F99::run($l0, 48);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
}
}
