<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F14 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = __loadI32($l0 + 12);
$l2 = $t0;
$l3 = (int)(($l2 === 131072));
$l4 = ($l3) ? 12 : 0;
$t1 = __loadI32($l0 + 8);
$l5 = $t1;
do {
do {
$t2 = $l3;
if ($t2) { break 1; }
$l6 = $l4;
$t3 = ($l2 !== 65536);
if ($t3) { break 2; }
} while (false);
$l6 = ((($l4 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
} while (false);
do {
do {
$t4 = $l5;
if ($t4) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t5 = __loadI32($l0 + 4);
$l0 = ($t5 + 8) & 0xFFFFFFFF;
$l3 = 0;
$l7 = $l5;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t6 = __loadI32($l0);
$l3 = ((($t6 << (4 & 31)) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF;
$l0 = ($l0 + 32) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t7 = $l7;
if ($t7) { continue 1; }
break;
}
} while (false);
$l0 = ((((__mul32($l5, 12)) + $l6) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF;
do {
$t8 = ($l1 === 0);
if ($t8) { break 1; }
do {
do {
$t9 = ($l2 === 131072);
if ($t9) { break 1; }
$t10 = ($l2 !== 65536);
if ($t10) { break 2; }
} while (false);
$l4 = ((($l4 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
} while (false);
$l0 = ($l4 + $l0) & 0xFFFFFFFF;
} while (false);
return $l0;
}
}
