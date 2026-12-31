<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F141 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
$l2 = ($l0 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t0 = __loadI32($l2);
$l3 = $t0;
$l4 = ((($l3 ^ (__rotl32($l3, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l3, 32 - (8 & 31)));
$l0 = ($l0 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t1 = __loadI32($l0);
$l3 = $t1;
$l3 = ((($l3 ^ (__rotl32($l3, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l3, 32 - (8 & 31)));
$l3 = (((int)(($l4 > $l3))) - ((int)(($l4 < $l3)))) & 0xFFFFFFFF;
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$l3 = $l3 >> (31 & 31);
break 2;
} while (false);
$t3 = __loadI32($l2 + 4);
$t4 = __loadI32($l0 + 4);
$l3 = (int)(($t3 < $t4));
} while (false);
$t5 = __loadI64((($l3) ? $l0 : $l2));
$l5 = $t5;
$t6 = __loadI64((($l3) ? $l2 : $l0));
__storeI64($l0, $t6);
__storeI64($l2, $l5);
}
}
