<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F83 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$l5 = ($l5 + 22) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l6 === 0);
if ($t1) { break 2; }
do {
do {
do {
$t2 = __loadI3216U((($l5 + 4294967294) & 0xFFFFFFFF));
$t3 = F1908::run($l0, $l1, $l2, $l3, $l4, $t2);
$l7 = $t3;
$t4 = (($l7 & 65535) !== 3);
if ($t4) { break 1; }
$l7 = 1;
break 2;
} while (false);
$t5 = (((($l7 + 4294967295) & 0xFFFFFFFF) & 65535) > 1);
if ($t5) { break 2; }
$l7 = 0;
} while (false);
__storeI328($l5, $l7);
} while (false);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l5 = ($l5 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
}
}
