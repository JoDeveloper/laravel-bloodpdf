<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2755 {
public static function run($l0) {
$l3 = 0.0;
$l4 = 0.0;
$l1 = \abs($l0);
$l2 = \unpack('q', \pack('e', $l1))[1];
if ((namespace\__ltu64(-423338364972826625, (namespace\__add64($l2, -4904419994206470144))))) { goto B2; }
$s0 = (namespace\__ltu64((namespace\__add64($l2, -9218868437227405313)), -4737786807993761793)) ? $l0 : (namespace\__copysign((1.5707963267948966), $l0));
return $s0;
B2:
$l3 = 0.0;
if (((((int)(($l1 < (0.4375)))) === 0))) { goto B12; }
$l4 = 0.0;
goto B11;
B12:
if (((((int)(($l1 < (1.1875)))) === 0))) { goto B18; }
if (((((int)(($l1 < (0.6875)))) === 0))) { goto B21; }
$l1 = namespace\__fdiv((($l1 + $l1) + (-1.0)), ($l1 + (2.0)));
$l4 = 2.2698777452961687E-17;
$l3 = 0.4636476090008061;
goto B11;
B21:
$l1 = namespace\__fdiv(($l1 + (-1.0)), ($l1 + (1.0)));
$l4 = 3.061616997868383E-17;
$l3 = 0.7853981633974483;
goto B11;
B18:
if ((($l1 < (2.4375)))) { goto B34; }
$l1 = namespace\__fdiv((-1.0), $l1);
$l4 = 6.123233995736766E-17;
$l3 = 1.5707963267948966;
goto B11;
B34:
$l1 = namespace\__fdiv(($l1 + (-1.5)), (($l1 * (1.5)) + (1.0)));
$l4 = 1.3903311031230998E-17;
$l3 = 0.982793723247329;
B11:
return namespace\__copysign((F2758::run($l1, $l3, $l4)), $l0);
}
}
