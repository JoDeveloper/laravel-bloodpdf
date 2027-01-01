<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1907 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
$l10 = 0;
$l11 = 0;
$l9 = 1;
if (((($l7 & 65535) === 65535))) { goto B3; }
$l10 = $l5 & 65535;
if ((($l10 === 0))) { goto B6; }
if ((($l10 === 16))) { goto B11; }
if ((($l10 !== 8))) { goto B10; }
$s0 = $l8;
return $s0;
B11:
$l9 = 0;
if (((($l8 & 1) === 0))) { goto B3; }
$s0 = (F2474::run($l0, $l1, $l2, $l4, $l6, $l7)) ^ 1;
return $s0;
B10:
$l11 = (F1908::run($l0, $l1, $l2, $l3, $l4, $l7));
$l10 = $l11 & 65535;
if (((($l5 & 2) === 0))) { goto B29; }
if ((($l10 === 1))) { goto B3; }
B29:
if (((($l5 & 4) === 0))) { goto B35; }
if (((($l11 & 65535) === 2))) { goto B3; }
B35:
$l10 = (($l3 === 0)) ? $l8 : ((int)(($l10 === 3)));
if (((($l5 & 8) >> (3 & 31)) & $l10)) { goto B3; }
$l9 = 1;
if (((((($l5 & 16) >> (4 & 31)) & $l10) !== 1))) { goto B6; }
if (((((F2474::run($l0, $l1, $l2, $l4, $l6, $l7)) & 1) === 0))) { goto B3; }
B6:
$l9 = 0;
B3:
return $l9;
}
}
