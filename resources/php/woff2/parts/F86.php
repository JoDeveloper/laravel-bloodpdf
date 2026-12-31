<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F86 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l4 = 0;
$l4 = 0;
do {
do {
$t0 = (__s32($l3) >= __s32(0));
if ($t0) { break 1; }
$l1 = 1;
$l2 = 4;
break 2;
} while (false);
do {
do {
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = F27::run($l2, $l1, 1, $l3);
$l4 = $t2;
break 2;
} while (false);
$t3 = F1::run($l3);
$l4 = $t3;
} while (false);
do {
do {
$t4 = $l4;
if ($t4) { break 1; }
$l1 = 1;
__storeI32($l0 + 4, 1);
break 2;
} while (false);
__storeI32($l0 + 4, $l4);
$l1 = 0;
} while (false);
$l2 = 8;
$l4 = $l3;
} while (false);
__storeI32((($l0 + $l2) & 0xFFFFFFFF), $l4);
__storeI32($l0, $l1);
}
}
