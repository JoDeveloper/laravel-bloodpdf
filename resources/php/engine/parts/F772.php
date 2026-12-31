<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F772 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$t0 = __loadF64($l1 + 504);
$t1 = F811::run($t0);
$l2 = $t1;
$t2 = __loadF64($l1 + 488);
$t3 = F811::run($t2);
$l3 = $t3;
$t4 = __loadF64($l1 + 480);
$t5 = F811::run($t4);
$l4 = $t5;
$t6 = __loadF64($l1 + 496);
$t7 = F811::run($t6);
$l5 = $t7;
$t8 = __loadF64($l1 + 416);
$t9 = __loadI328U((($l1 + 428) & 0xFFFFFFFF));
$t10 = F773::run($t8, $t9);
$l6 = $t10;
$t11 = __loadF64($l1 + 384);
$t12 = __loadI328U((($l1 + 396) & 0xFFFFFFFF));
$t13 = F773::run($t11, $t12);
$l7 = $t13;
$t14 = __loadF64($l1 + 368);
$t15 = __loadI328U((($l1 + 380) & 0xFFFFFFFF));
$t16 = F773::run($t14, $t15);
$t17 = __loadF64($l1 + 400);
$t18 = __loadI328U((($l1 + 412) & 0xFFFFFFFF));
$t19 = F773::run($t17, $t18);
$t20 = __loadF64($l1 + 520);
$t21 = __loadF64($l1 + 536);
$l8 = (($t16 + $t19) + $t20) + $t21;
$l9 = 36.0;
$t22 = __loadF64($l1 + 472);
$l10 = ((\floor(((($t22 * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75);
$l11 = 36.0;
do {
$t23 = __loadF64($l1 + 464);
$t24 = __loadF64($l1 + 544);
$t25 = __loadF64($l1 + 528);
$l2 = (((((\floor(((($t23 * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75)) - $l2) - $l3) - ((($l6 + $l7) + $t24) + $t25);
$t26 = ($l2 < (36.0));
if ($t26) { break 1; }
$l11 = 36.0;
$l12 = \unpack('q', \pack('e', $l2))[1];
$t27 = __ltu64(9218868437227405312, ($l12 & 9223372036854775807));
if ($t27) { break 1; }
$l11 = (($l2 > (36.0))) ? $l2 : (\unpack('e', \pack('q', ($l12 & 4630263366890291200)))[1]);
} while (false);
do {
$l2 = (($l10 - $l4) - $l5) - $l8;
$t28 = ($l2 < (36.0));
if ($t28) { break 1; }
$l12 = \unpack('q', \pack('e', $l2))[1];
$t29 = __ltu64(9218868437227405312, ($l12 & 9223372036854775807));
if ($t29) { break 1; }
$l9 = (($l2 > (36.0))) ? $l2 : (\unpack('e', \pack('q', ($l12 & 4630263366890291200)))[1]);
} while (false);
__storeF64($l0 + 8, $l9);
__storeF64($l0, $l11);
}
}
