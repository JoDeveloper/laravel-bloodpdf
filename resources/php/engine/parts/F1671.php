<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1671 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l9 = (__ltu64($l9, $l10)) ? $l10 : $l9;
$l8 = ((((__mul32((($l10 & 0xFFFFFFFF)), 20)) + $l8) & 0xFFFFFFFF) + 14) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t0 = ($l9 !== $l10);
if ($t0) { break 1; }
$l9 = 0;
$l10 = 0;
break 2;
} while (false);
$t1 = __loadI3216U((($l8 + 4294967294) & 0xFFFFFFFF));
$t2 = __loadI328U($l8);
$t3 = F1668::run($l1, $l2, $l3, $l4, $l5, $l6, $l7, $t1, $t2);
$t4 = $t3 & 1;
if ($t4) { break 2; }
$l9 = 1;
} while (false);
__storeI64($l0 + 8, $l10);
__storeI64($l0, $l9);
return;
} while (false);
$l8 = ($l8 + 20) & 0xFFFFFFFF;
$l10 = __add64($l10, 1);
continue 1;
}
}
}
