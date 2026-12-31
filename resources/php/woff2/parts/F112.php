<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F112 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l9 = 0;
$l10 = 0;
$l9 = 0;
$l10 = 0;
do {
$l8 = (($l8 & 3) + $l7) & 0xFFFFFFFF;
$t0 = ($l8 >= $l6);
if ($t0) { break 1; }
$t1 = __loadI328U((($l5 + $l8) & 0xFFFFFFFF));
$l10 = $t1;
} while (false);
$l8 = 4;
do {
$t2 = __loadI32($l4 + 4);
$t3 = ($l10 >= $t2);
if ($t3) { break 1; }
$t4 = __loadI32($l4 + 12);
$l8 = $t4;
$t5 = __loadI32($l4);
$t6 = __loadI32((($t5 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t6;
$l9 = ($l8 - $l10) & 0xFFFFFFFF;
$l9 = (($l9 > $l8)) ? 0 : $l9;
$t7 = __loadI32($l4 + 8);
$l8 = (($l8 < $l10)) ? 4 : (($t7 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
} while (false);
$l4 = 0;
do {
$l3 = (((($l3 >> (16 & 31)) + $l2) & 0xFFFFFFFF) + (($l1 & (((4294967295 << ($l3 & 31)) & 0xFFFFFFFF) ^ 4294967295)) >> (8 & 31))) & 0xFFFFFFFF;
$t8 = ($l3 >= $l9);
if ($t8) { break 1; }
$t9 = __loadI32((($l8 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t9;
} while (false);
__storeI32($l0, $l4 >> (16 & 31));
__storeI32($l0 + 4, ($l4 & 7) | 8);
}
}
