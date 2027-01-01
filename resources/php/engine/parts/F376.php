<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F376 {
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
$t0 = __loadF64($l1 + 504);
$t1 = F622::run($t0);
$l2 = $t1;
$t2 = __loadF64($l1 + 488);
$t3 = F622::run($t2);
$l3 = $t3;
$t4 = __loadF64($l1 + 480);
$t5 = F622::run($t4);
$l4 = $t5;
$t6 = __loadF64($l1 + 496);
$t7 = F622::run($t6);
$l5 = $t7;
$t8 = __loadF64($l1 + 416);
$t9 = __loadI328U((($l1 + 428) & 0xFFFFFFFF));
$t10 = F623::run($t8, $t9);
$l6 = $t10;
$t11 = __loadF64($l1 + 384);
$t12 = __loadI328U((($l1 + 396) & 0xFFFFFFFF));
$t13 = F623::run($t11, $t12);
$l7 = $t13;
$t14 = __loadF64($l1 + 368);
$t15 = __loadI328U((($l1 + 380) & 0xFFFFFFFF));
$t16 = F623::run($t14, $t15);
$l8 = $t16;
$t17 = __loadF64($l1 + 400);
$t18 = __loadI328U((($l1 + 412) & 0xFFFFFFFF));
$t19 = F623::run($t17, $t18);
$l9 = $t19;
$t20 = __loadF64($l1 + 464);
$t21 = __loadF64($l1 + 544);
$t22 = __loadF64($l1 + 528);
$t23 = F152::run(36.0, (((((\floor(((($t20 * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75)) - $l2) - $l3) - ((($l6 + $l7) + $t21) + $t22));
$l2 = $t23;
$t24 = __loadF64($l1 + 472);
$t25 = __loadF64($l1 + 520);
$t26 = __loadF64($l1 + 536);
$t27 = F152::run(36.0, (((((\floor(((($t24 * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75)) - $l4) - $l5) - ((($l8 + $l9) + $t25) + $t26));
__storeF64($l0 + 8, $t27);
__storeF64($l0, $l2);
}
}
