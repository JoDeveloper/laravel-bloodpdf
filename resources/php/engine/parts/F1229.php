<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1229 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = 0;
if ((($l1 != (0.0)))) { goto B9; }
if ((($l2 == (0.0)))) { goto B8; }
B9:
$l4 = ($l0 + 168) & 0xFFFFFFFF;
$l5 = (namespace\__loadI32($l0 + 168));
$l6 = (namespace\__loadI64($l0 + 176));
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l7))) { goto B21; }
if ((((namespace\__loadF64($l5)) != $l1))) { goto B27; }
if ((((namespace\__loadF64((($l5 + 8) & 0xFFFFFFFF))) == $l2))) { goto B26; }
B27:
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l5 = ($l5 + 16) & 0xFFFFFFFF;
continue 1;
B26:
break;
}
$s0 = ($l7 & 0xFFFFFFFF);
return $s0;
B21:
if ((((65534 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B8; }
$l5 = (namespace\f69($l4, 16, 1961905821));
namespace\__storeF64($l5 + 8, $l2);
namespace\__storeF64($l5, $l1);
$l3 = ($l6 & 0xFFFFFFFF);
B8:
return $l3;
}
}
