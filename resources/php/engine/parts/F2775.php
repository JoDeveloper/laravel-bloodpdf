<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2775 {
public static function run($l0, $l1) {
$l3 = 0.0;
$l4 = 0;
$l2 = 1.0;
if ((($l0 == (1.0)))) { goto B4; }
if ((($l1 == (0.0)))) { goto B4; }
if ((((int)(($l0 != $l0))) | ((int)(($l1 != $l1))))) { goto B10; }
if ((($l1 != (1.0)))) { goto B9; }
$s0 = $l0;
return $s0;
B10:
$s0 = $l0 + $l1;
return $s0;
B9:
$l2 = 0.0;
if ((($l0 != (0.0)))) { goto B22; }
$l3 = INF;
if ((((\unpack('q', \pack('e', $l0))[1]) === 0))) { goto B26; }
$l4 = (F2776::run($l1)) & 1;
$l2 = ($l4) ? (-0.0) : (0.0);
$l3 = ($l4) ? (-INF) : (INF);
B26:
$s0 = (($l1 < (0.0))) ? $l3 : $l2;
return $s0;
B22:
if ((($l0 < (0.0)))) { goto B37; }
$s0 = (F2777::run($l0, $l1));
return $s0;
B37:
if ((((\abs($l1)) == (INF)))) { goto B3; }
if ((($l0 != (-INF)))) { goto B46; }
$l4 = (F2776::run($l1)) & 1;
$s0 = (($l1 > (0.0))) ? (($l4) ? (-INF) : (INF)) : (($l4) ? (-0.0) : (0.0));
return $s0;
B46:
if ((((namespace\__ftrunc($l1)) == $l1))) { goto B54; }
$s0 = NAN;
return $s0;
B54:
$l0 = (F2777::run(-$l0, $l1));
$l2 = ((F2776::run($l1)) & 1) ? (-$l0) : $l0;
B4:
$s0 = $l2;
return $s0;
B3:
if ((($l0 != (-1.0)))) { goto B68; }
$s0 = 1.0;
return $s0;
B68:
return (F2777::run(-$l0, $l1));
}
}
