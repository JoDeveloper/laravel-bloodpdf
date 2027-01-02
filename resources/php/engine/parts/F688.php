<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F688 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$t0 = namespace\__loadI64($l1 + 32);
$t1 = namespace\__loadI64($l1 + 8);
$t2 = namespace\__loadI64($l1 + 56);
$l2 = namespace\__add64(((\is_int($v64 = $t0 + $t1) ? $v64 : namespace\__add64($t0, $t1))), $t2);
if ((((16777216 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B3; }
$l3 = (namespace\__loadI64($l0 + 4856));
if ((!namespace\__ltu64(((\is_int($v64 = 16777216 - $l2) ? $v64 : namespace\__sub64(16777216, $l2))), $l3))) { goto B2; }
B3:
F336::run($l1);
$s0 = 0;
return $s0;
B2:
namespace\__storeI64($l0 + 4856, (\is_int($v64 = $l3 + $l2) ? $v64 : namespace\__add64($l3, $l2)));
$t6 = F247::run(($l0 + 4400) & 0xFFFFFFFF, 96, 563326301);
namespace\__copy($__bloodpdfEngineM, $t6, $l1, 96);
return 1;
}
}
