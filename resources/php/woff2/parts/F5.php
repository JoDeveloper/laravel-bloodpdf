<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F5 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = __loadI32($l1 + 4);
$l2 = $t0;
$t1 = $l2;
if ($t1) { break 1; }
$l3 = 1;
break 2;
} while (false);
$l4 = ($l2 + 4294967295) & 0xFFFFFFFF;
__storeI32($l1 + 4, $l4);
$l3 = 1;
$t2 = __loadI32($l1);
$l5 = $t2;
__storeI32($l1, ($l5 + 1) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
$t3 = __loadI328U($l5);
$l6 = $t3;
$t4 = ($l6 + 4294967043) & 0xFFFFFFFF;
if ($t4 === 0) { break 3; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 1; } else { break 5; }
} while (false);
$t5 = $l4;
if ($t5) { break 3; }
break 5;
} while (false);
$t6 = ($l4 === 0);
if ($t6) { break 4; }
__storeI32($l1 + 4, ($l2 + 4294967294) & 0xFFFFFFFF);
__storeI32($l1, ($l5 + 2) & 0xFFFFFFFF);
$t7 = __loadI328U($l5 + 1);
$l6 = ($t7 + 506) & 0xFFFFFFFF;
break 3;
} while (false);
$t8 = ($l2 < 3);
if ($t8) { break 4; }
__storeI32($l1 + 4, ($l2 + 4294967293) & 0xFFFFFFFF);
__storeI32($l1, ($l5 + 3) & 0xFFFFFFFF);
$t9 = __loadI3216U($l5 + 1);
$l1 = $t9;
$l6 = ((($l1 << (8 & 31)) & 0xFFFFFFFF) | ($l1 >> (8 & 31))) & 65535;
break 2;
} while (false);
__storeI32($l1 + 4, ($l2 + 4294967294) & 0xFFFFFFFF);
__storeI32($l1, ($l5 + 2) & 0xFFFFFFFF);
$t10 = __loadI328U($l5 + 1);
$l6 = ($t10 + 253) & 0xFFFFFFFF;
} while (false);
$l3 = 0;
break 2;
} while (false);
} while (false);
__storeI32($l0 + 4, $l6);
__storeI32($l0, $l3);
}
}
