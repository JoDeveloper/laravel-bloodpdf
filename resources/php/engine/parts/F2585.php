<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2585 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = (namespace\__loadI64($l2));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B6; }
namespace\__storeI64($l2, (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1)));
$l0 = ($l0 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = (namespace\__loadI648U(((((namespace\__loadI328U($l0)) & 127) + 1249540) & 0xFFFFFFFF)));
$l5 = (($l4 >> 1) & 9223372036854775807);
if (((($l4 & 1) === 0))) { goto B17; }
$l6 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l1 = 5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l3))) { goto B5; }
namespace\__storeI64($l2, (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2)));
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l4 = (namespace\__loadI648U(((((namespace\__loadI328U($l0)) & 127) + 1249540) & 0xFFFFFFFF)));
$l5 = (((($l4 >> 1) & 9223372036854775807)) << ($l1 & 63)) | $l5;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l1 = (\is_int($v64 = $l1 + 5) ? $v64 : namespace\__add64($l1, 5));
if (((((int)((($l4 & 1) === 0))) === 0))) { continue 1; }
break;
}
B17:
$s0 = $l5;
return $s0;
B6:
namespace\f48(1512518941, 6);
namespace\__trap();
B5:
namespace\f48(1512518941, 40);
namespace\__trap();
}
}
