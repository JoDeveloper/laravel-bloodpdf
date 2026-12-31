<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F2 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = __loadI32($l1 + 4);
$l2 = ($t0 + 4294967295) & 0xFFFFFFFF;
$t1 = __loadI32($l1);
$l3 = $t1;
$l4 = 0;
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
$t2 = ($l4 === 5);
if ($t2) { break 1; }
$t3 = ($l2 !== 4294967295);
if ($t3) { break 2; }
} while (false);
$l6 = 1;
break 3;
} while (false);
__storeI32($l1 + 4, $l2);
$l6 = 1;
$l7 = ($l3 + $l4) & 0xFFFFFFFF;
__storeI32($l1, ($l7 + 1) & 0xFFFFFFFF);
do {
$t4 = __loadI328S($l7);
$l7 = $t4;
$t5 = ((((int)(($l4 === 0))) & ((int)(($l7 === 4294967168)))) === 0);
if ($t5) { break 1; }
break 3;
} while (false);
$t6 = ($l5 > 33554431);
if ($t6) { break 2; }
$l5 = (($l5 << (7 & 31)) & 0xFFFFFFFF) | ($l7 & 127);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t7 = (__s32($l7) <= __s32(4294967295));
if ($t7) { continue 1; }
break;
}
$l6 = 0;
} while (false);
__storeI32($l0 + 4, $l5);
__storeI32($l0, $l6);
}
}
