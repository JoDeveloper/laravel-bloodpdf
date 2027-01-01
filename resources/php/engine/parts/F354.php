<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F354 {
public static function run($l0, $l1) {
$l2 = (F662::run((namespace\__loadF64($l1 + 504))));
$l3 = (F662::run((namespace\__loadF64($l1 + 488))));
$l4 = (F662::run((namespace\__loadF64($l1 + 480))));
$l5 = (F662::run((namespace\__loadF64($l1 + 496))));
$t8 = namespace\__loadF64($l1 + 416);
$t9 = namespace\__loadI328U((($l1 + 428) & 0xFFFFFFFF));
$l6 = (F663::run($t8, $t9));
$t11 = namespace\__loadF64($l1 + 384);
$t12 = namespace\__loadI328U((($l1 + 396) & 0xFFFFFFFF));
$l7 = (F663::run($t11, $t12));
$t14 = namespace\__loadF64($l1 + 368);
$t15 = namespace\__loadI328U((($l1 + 380) & 0xFFFFFFFF));
$t16 = F663::run($t14, $t15);
$t17 = namespace\__loadF64($l1 + 400);
$t18 = namespace\__loadI328U((($l1 + 412) & 0xFFFFFFFF));
$t19 = F663::run($t17, $t18);
$t20 = namespace\__loadF64($l1 + 520);
$t21 = namespace\__loadF64($l1 + 536);
$l8 = (($t16 + $t19) + $t20) + $t21;
$l9 = 36.0;
$l10 = ((\floor(((((namespace\__loadF64($l1 + 472)) * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75);
$l11 = 36.0;
$t23 = namespace\__loadF64($l1 + 464);
$t24 = namespace\__loadF64($l1 + 544);
$t25 = namespace\__loadF64($l1 + 528);
$l2 = (((((\floor(((($t23 * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75)) - $l2) - $l3) - ((($l6 + $l7) + $t24) + $t25);
if ((($l2 < (36.0)))) { goto B34; }
$l11 = 36.0;
if ((($l2 != $l2))) { goto B34; }
$l11 = $l2;
if ((($l2 != (36.0)))) { goto B34; }
$l11 = 36.0;
B34:
$l2 = (($l10 - $l4) - $l5) - $l8;
if ((($l2 < (36.0)))) { goto B49; }
if ((($l2 != $l2))) { goto B49; }
$l9 = $l2;
if ((($l2 != (36.0)))) { goto B49; }
$l9 = 36.0;
B49:
namespace\__storeF64($l0 + 8, $l9);
namespace\__storeF64($l0, $l11);
}
}
