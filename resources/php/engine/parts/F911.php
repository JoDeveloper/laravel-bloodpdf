<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F911 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l7 = $l5 + (0.001);
$l8 = $l6 + (-0.001);
$l4 = $l3 + $l4;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = ($l1 + (__mul32((($l9 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l2 === $l9);
if ($t0) { break 3; }
do {
do {
$t1 = __loadF64((($l10 + 16) & 0xFFFFFFFF));
$l5 = $t1;
$t2 = (((int)(($l5 > (0.0)))) === 0);
if ($t2) { break 1; }
$t3 = __loadF64((($l10 + 8) & 0xFFFFFFFF));
$l6 = $t3;
$t4 = (((int)(($l6 < $l8))) === 0);
if ($t4) { break 1; }
$t5 = __loadF64((($l10 + 24) & 0xFFFFFFFF));
$t6 = (((int)((($l6 + $t5) > $l7))) === 0);
if ($t6) { break 1; }
$l11 = __add64($l9, 1);
$t7 = __loadI328U((($l10 + 32) & 0xFFFFFFFF));
$t8 = ($t7 + 4294967295) & 0xFFFFFFFF;
if ($t8 === 0) { break 2; } elseif ($t8 === 1) { break 4; } else { break 1; }
} while (false);
$l9 = __add64($l9, 1);
$l10 = ($l10 + 40) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t9 = __loadF64($l10);
$t10 = F152::run($l3, $l5 + $t9);
$l3 = $t10;
$l9 = $l11;
continue 3;
} while (false);
$t11 = __loadF64($l10);
$t12 = F157::run($l4, $t11);
$l4 = $t12;
$l9 = $l11;
continue 2;
} while (false);
break;
}
$t13 = F152::run($l3, $l4);
__storeF64($l0 + 8, $t13);
__storeF64($l0, $l3);
}
}
