<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F996 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
do {
do {
$t0 = __loadI328U((($l1 + 1336) & 0xFFFFFFFF));
$l9 = $t0;
$t1 = ($l9 === 2);
if ($t1) { break 1; }
$l10 = $l2;
$t2 = ($l9 !== 3);
if ($t2) { break 2; }
$l10 = $l2;
$t3 = __loadF64((($l1 + 1328) & 0xFFFFFFFF));
$t4 = ($t3 == (0.0));
if ($t4) { break 2; }
} while (false);
$t5 = __loadI328U((($l1 + 2853) & 0xFFFFFFFF));
$t6 = F934::run(($l1 + 1320) & 0xFFFFFFFF, 0.0);
$t7 = F151::run($t5, $t6, $l3, $l4, $l5, $l6);
$t8 = F54::run($l2, $t7);
$l10 = $t8;
} while (false);
do {
do {
$t9 = __loadI328U((($l1 + 1408) & 0xFFFFFFFF));
$l9 = $t9;
$t10 = ($l9 === 2);
if ($t10) { break 1; }
$t11 = ($l9 !== 3);
if ($t11) { break 2; }
$t12 = __loadF64((($l1 + 1400) & 0xFFFFFFFF));
$t13 = ($t12 == (0.0));
if ($t13) { break 2; }
} while (false);
$t14 = __loadI328U((($l1 + 2853) & 0xFFFFFFFF));
$t15 = F934::run(($l1 + 1392) & 0xFFFFFFFF, 0.0);
$t16 = F151::run($t14, $t15, $l3, $l4, $l5, $l6);
$t17 = F54::run($l10, $t16);
$l10 = $t17;
} while (false);
F197::run($l8, ($l1 + 1368) & 0xFFFFFFFF, 0.0);
do {
$t18 = __loadI64($l8);
$t19 = ($t18 !== 1);
if ($t19) { break 1; }
$t20 = __loadI328U((($l1 + 2853) & 0xFFFFFFFF));
$t21 = __loadI64($l8 + 8);
$t22 = F151::run($t20, \unpack('e', \pack('q', $t21))[1], $l3, $l4, $l5, $l6);
$t23 = F55::run($l10, $t22);
$l10 = $t23;
} while (false);
__storeI64($l0 + 16, 0);
__storeF64($l0, $l7 + $l10);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
$t24 = F55::run($l2, $l10);
__storeF64($l0 + 8, $l7 + $t24);
$__bloodpdfEngineG0 = ($l8 + 16) & 0xFFFFFFFF;
}
}
