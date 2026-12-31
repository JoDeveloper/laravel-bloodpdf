<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F147 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = $l1 & 3;
do {
do {
$l3 = $l1 & 2147483644;
$t0 = $l3;
if ($t0) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l5 = (0 - ($l1 & 4294967292)) & 0xFFFFFFFF;
$l1 = $l0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t1 = __loadI32($l1);
$l6 = $t1;
$l4 = ((((($l6 ^ (__rotl32($l6, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l6, 32 - (8 & 31)))) + $l4) & 0xFFFFFFFF;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$t2 = $l5;
if ($t2) { continue 1; }
break;
}
} while (false);
$l1 = ($l0 + $l3) & 0xFFFFFFFF;
do {
do {
do {
do {
$t3 = $l2;
if ($t3 === 0) { break 4; } elseif ($t3 === 1) { break 3; } elseif ($t3 === 2) { break 2; } elseif ($t3 === 3) { break 1; } else { break 4; }
} while (false);
$t4 = __loadI3216U($l1);
$l6 = $t4;
$t5 = __loadI328U($l1 + 2);
$l1 = $l6 | (($t5 << (16 & 31)) & 0xFFFFFFFF);
$l2 = ((($l6 ^ (__rotl32($l1, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l1, 32 - (8 & 31)));
break 3;
} while (false);
$t6 = __loadI3216U($l1);
$l1 = $t6;
$l2 = ((($l1 | (__rotl32($l1, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l1, 32 - (8 & 31)));
break 2;
} while (false);
$t7 = __loadI328U($l1);
$l2 = ($t7 << (24 & 31)) & 0xFFFFFFFF;
} while (false);
return ($l2 + $l4) & 0xFFFFFFFF;
}
}
