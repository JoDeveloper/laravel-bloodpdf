<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2195 {
public static function run($l0) {
$l1 = 0.0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
do {
$l1 = \abs($l0);
$l2 = \unpack('q', \pack('e', $l1))[1];
$t0 = __ltu64(-423338364972826625, (__add64($l2, -4904419994206470144)));
if ($t0) { break 1; }
$s0 = (__ltu64((__add64($l2, -9218868437227405313)), -4737786807993761793)) ? $l0 : (__copysign((1.5707963267948966), $l0));
return $s0;
} while (false);
$l3 = 0.0;
do {
do {
$t1 = (((int)(($l1 < (0.4375)))) === 0);
if ($t1) { break 1; }
$l4 = 0.0;
break 2;
} while (false);
do {
$t2 = (((int)(($l1 < (1.1875)))) === 0);
if ($t2) { break 1; }
do {
$t3 = (((int)(($l1 < (0.6875)))) === 0);
if ($t3) { break 1; }
$l1 = __fdiv((($l1 + $l1) + (-1.0)), ($l1 + (2.0)));
$l4 = 2.2698777452961687E-17;
$l3 = 0.4636476090008061;
break 3;
} while (false);
$l1 = __fdiv(($l1 + (-1.0)), ($l1 + (1.0)));
$l4 = 3.061616997868383E-17;
$l3 = 0.7853981633974483;
break 2;
} while (false);
do {
$t4 = ($l1 < (2.4375));
if ($t4) { break 1; }
$l1 = __fdiv((-1.0), $l1);
$l4 = 6.123233995736766E-17;
$l3 = 1.5707963267948966;
break 2;
} while (false);
$l1 = __fdiv(($l1 + (-1.5)), (($l1 * (1.5)) + (1.0)));
$l4 = 1.3903311031230998E-17;
$l3 = 0.982793723247329;
} while (false);
$t5 = F2196::run($l1, $l3, $l4);
return __copysign($t5, $l0);
}
}
