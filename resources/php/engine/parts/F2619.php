<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2619 {
public static function run($l0, $l1) {
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$t0 = namespace\__loadI328U($l0 + 64);
$l2 = (namespace\__loadF64((($l0 + ((($t0 << (3 & 31)) & 0xFFFFFFFF) & 8)) & 0xFFFFFFFF)));
if ((((namespace\__loadI328U($l0 + 65)) !== 1))) { goto B9; }
$l3 = (namespace\__loadI64($l0 + 32));
$l4 = (\is_int($v64 = $l3 - $l1) ? $v64 : namespace\__sub64($l3, $l1));
if (((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B8; }
$l1 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
if (((($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B7; }
B9:
if (((namespace\__loadI328U($l0 + 67)))) { goto B23; }
$l5 = 0.0;
if ((((namespace\__loadI64($l0 + 32)) !== 1))) { goto B22; }
B23:
$l5 = 0.5;
B22:
$t11 = F2620::run($l0);
$s0 = $l2 + ($t11 * ($l5 + (namespace\__u64tof($l1))));
return $s0;
B8:
namespace\f45(539931615, 13);
namespace\__trap();
B7:
namespace\f45(539931615, 12);
namespace\__trap();
}
}
