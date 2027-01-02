<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F531 {
public static function run($l0, $l1) {
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l2 = \unpack('q', \pack('e', $l1))[1];
$l3 = (int)((($l2 ^ \PHP_INT_MIN) < (4503599627370496 ^ \PHP_INT_MIN)));
$l2 = ($l3) ? (\unpack('q', \pack('e', ($l1 * (18014398509481984.0))))[1]) : $l2;
namespace\__storeF64($l0, (float)(namespace\__add64((namespace\__shru64(((\is_int($v64 = $l2 + 2638147582215218) ? $v64 : namespace\__add64($l2, 2638147582215218))), 52)), (($l3) ? -1077 : -1023))));
$l4 = \unpack('e', \pack('q', (namespace\__sub64($l2, ((namespace\__add64($l2, -4604544271217802190)) & -4503599627370496)))))[1];
$l1 = $l4 + (-1.0);
$l5 = $l1 * ($l1 * (0.5));
$l2 = (\unpack('q', \pack('e', ($l1 - $l5)))[1]) & -4294967296;
namespace\__storeI64($l0 + 8, $l2);
$t0 = ($l1 - (\unpack('e', \pack('q', $l2))[1])) - $l5;
$l1 = namespace\__fdiv($l1, ($l4 + (1.0)));
$t1 = $l1;
$l1 = $l1 * $l1;
$l4 = $l1 * $l1;
$l6 = $l4 * $l4;
namespace\__storeF64($l0 + 16, $t0 + ($t1 * ($l5 + (($l1 + $l1) * (((($l1 * (0.2)) + (0.3333333333333333)) + ($l4 * (($l1 * (0.1111111111111111)) + (0.14285714285714285)))) + ($l6 * (($l6 * (($l1 * (0.047619047619047616)) + (0.05263157894736842))) + ((($l1 * (0.07692307692307693)) + (0.09090909090909091)) + ($l4 * (($l1 * (0.058823529411764705)) + (0.06666666666666667)))))))))));
}
}
