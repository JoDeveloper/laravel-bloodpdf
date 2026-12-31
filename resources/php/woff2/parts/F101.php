<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F101 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$t0 = F98::run();
$l2 = $t0;
__storeI3216($l2 + 94, 0);
__storeI32($l2, 0);
$t1 = __loadI32($l1 + 8);
$l3 = $t1;
$t2 = __loadI32($l1);
$l4 = $t2;
$t3 = __loadI3216U($l4 + 94);
$l5 = (($l3 ^ 4294967295) + $t3) & 0xFFFFFFFF;
__storeI3216($l2 + 94, $l5);
do {
$t4 = ($l5 >= 12);
if ($t4) { break 1; }
$l6 = ($l4 + 4) & 0xFFFFFFFF;
$l7 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$t5 = __loadI32((($l6 + $l7) & 0xFFFFFFFF));
$l8 = $t5;
$l9 = ($l4 + 48) & 0xFFFFFFFF;
$t6 = __loadI32((($l9 + $l7) & 0xFFFFFFFF));
$l10 = $t6;
$l7 = ($l7 + 4) & 0xFFFFFFFF;
do {
$l5 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$l11 = (int)(($l5 === 0));
$t7 = $l11;
if ($t7) { break 1; }
__copy($__bloodpdfWoff2M, ($l2 + 4) & 0xFFFFFFFF, ($l6 + $l7) & 0xFFFFFFFF, $l5);
} while (false);
do {
$t8 = $l11;
if ($t8) { break 1; }
__copy($__bloodpdfWoff2M, ($l2 + 48) & 0xFFFFFFFF, ($l9 + $l7) & 0xFFFFFFFF, $l5);
} while (false);
__storeI32($l0 + 20, $l10);
__storeI32($l0 + 16, $l8);
__storeI3216($l4 + 94, $l3);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, $l2);
__storeI32($l0, $l4);
$t9 = __loadI32($l1 + 4);
__storeI32($l0 + 4, $t9);
return;
} while (false);
F23::run(0, $l5, 11, 1191188);
throw new \RuntimeException('wasm trap: unreachable');
}
}
