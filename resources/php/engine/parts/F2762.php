<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2762 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
if ((((int)(($l1 != $l1))) | ((int)(($l0 != $l0))))) { goto B3; }
$l2 = \unpack('q', \pack('e', $l0))[1];
if (((((int)(($l1 > (0.0)))) === 0))) { goto B7; }
if ((($l1 != (INF)))) { goto B11; }
if ((((\abs($l0)) == (INF)))) { goto B10; }
B11:
$s0 = (F2761::run(namespace\__fdiv($l0, $l1)));
return $s0;
B10:
$s0 = (($l2 > -1)) ? (0.7853981633974483) : (-0.7853981633974483);
return $s0;
B7:
if ((($l1 < (0.0)))) { goto B2; }
if ((($l0 != (0.0)))) { goto B26; }
$l3 = (int)(($l2 > -1));
$s0 = (((\unpack('q', \pack('e', $l1))[1]) < 0)) ? (($l3) ? (3.141592653589793) : (-3.141592653589793)) : (($l3) ? (0.0) : (-0.0));
return $s0;
B26:
$s0 = (($l2 > -1)) ? (1.5707963267948966) : (-1.5707963267948966);
return $s0;
B3:
$s0 = $l0 + $l1;
return $s0;
B2:
if ((($l1 != (-INF)))) { goto B41; }
if ((((\abs($l0)) == (INF)))) { goto B40; }
B41:
$l1 = (F2761::run(namespace\__fdiv($l0, $l1)));
if ((($l2 > -1))) { goto B39; }
$s0 = $l1 + (-3.141592653589793);
return $s0;
B40:
$s0 = (($l2 > -1)) ? (2.356194490192345) : (-2.356194490192345);
return $s0;
B39:
return $l1 + (3.141592653589793);
}
}
