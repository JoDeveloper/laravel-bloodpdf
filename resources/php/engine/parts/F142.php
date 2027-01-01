<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F142 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
do {
$t0 = F252::run(($l1 + 1688) & 0xFFFFFFFF, $l2);
$l5 = $t0;
$t1 = (((int)(($l5 >= (0.0)))) === 0);
if ($t1) { break 1; }
$l4 = $l5;
$t2 = ($l5 != (0.0));
if ($t2) { break 1; }
$l4 = 0.0;
} while (false);
do {
$t3 = F252::run(($l1 + 1712) & 0xFFFFFFFF, $l2);
$l5 = $t3;
$t4 = (((int)(($l5 >= (0.0)))) === 0);
if ($t4) { break 1; }
$l3 = $l5;
$t5 = ($l5 != (0.0));
if ($t5) { break 1; }
$l3 = 0.0;
} while (false);
$l5 = 0.0;
$l6 = 0.0;
do {
$t6 = F252::run(($l1 + 1736) & 0xFFFFFFFF, $l2);
$l7 = $t6;
$t7 = (((int)(($l7 >= (0.0)))) === 0);
if ($t7) { break 1; }
$l6 = $l7;
$t8 = ($l7 != (0.0));
if ($t8) { break 1; }
$l6 = 0.0;
} while (false);
do {
$t9 = F252::run(($l1 + 1760) & 0xFFFFFFFF, $l2);
$l2 = $t9;
$t10 = (((int)(($l2 >= (0.0)))) === 0);
if ($t10) { break 1; }
$l5 = $l2;
$t11 = ($l2 != (0.0));
if ($t11) { break 1; }
$l5 = 0.0;
} while (false);
$t12 = F619::run($l6);
$l2 = $t12;
$t13 = F619::run($l3);
$l3 = $t13;
$t14 = F619::run($l4);
$l4 = $t14;
$t15 = F619::run($l5);
__storeF64($l0 + 24, $t15);
__storeF64($l0 + 16, $l2);
__storeF64($l0 + 8, $l3);
__storeF64($l0, $l4);
}
}
