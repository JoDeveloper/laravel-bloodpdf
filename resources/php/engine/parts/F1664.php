<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1664 {
public static function run($l0) {
$l2 = 0.0;
$l3 = 0;
$l4 = 0.0;
$l1 = (\unpack('q', \pack('e', $l0))[1]) & 9223372036854775807;
if (((((int)(($l1 === 0))) | ((int)(($l1 === 9218868437227405312)))) | ((int)(($l1 > 9218868437227405312))))) { goto B3; }
$l2 = \abs($l0);
$l3 = (int)(($l2 < (1.0E-290)));
$l2 = ($l3) ? ($l2 * (18014398509481984.0)) : $l2;
$l4 = \unpack('e', \pack('q', (namespace\__add64((namespace\__divu64((\unpack('q', \pack('e', $l2))[1]), 3)), 3071454945866678272))))[1];
$l4 = (((namespace\__fdiv($l2, ($l4 * $l4))) - $l4) * (0.3333333333333333)) + $l4;
$l4 = $l4 + (((namespace\__fdiv($l2, ($l4 * $l4))) - $l4) * (0.3333333333333333));
$l4 = $l4 + (((namespace\__fdiv($l2, ($l4 * $l4))) - $l4) * (0.3333333333333333));
$l2 = $l4 + (((namespace\__fdiv($l2, ($l4 * $l4))) - $l4) * (0.3333333333333333));
$l0 = namespace\__copysign((($l3) ? ($l2 * (3.814697265625E-6)) : $l2), $l0);
B3:
return $l0;
}
}
