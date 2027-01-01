<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1279 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
if ((((namespace\__loadI328U($l0 + 102)) !== 1))) { goto B9; }
$l5 = (namespace\__loadI32($l0 + 92));
if ((($l5 === 4294967295))) { goto B9; }
if ((!(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B8; }
$l6 = (namespace\__loadI32((((($l1 + ((($l5 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 664) & 0xFFFFFFFF)));
if ((($l6 === 0))) { goto B9; }
$l5 = (namespace\__loadI32($l3));
$l7 = (namespace\__loadI64($l3 + 8));
$l8 = 0;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l8))) { goto B29; }
if ((((namespace\__loadI32($l5)) !== $l6))) { goto B34; }
$t12 = namespace\__loadI64($l4 + 8);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN)))) { goto B7; }
$l5 = ((namespace\__loadI32($l4)) + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t15 = namespace\__loadF64($l5);
$t16 = namespace\__loadF64($l0 + 16);
namespace\__storeF64($l5, $t15 + $t16);
goto B9;
B34:
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B29:
namespace\f134($l3, $l6);
$t17 = namespace\__loadF64($l0 + 16);
F949::run($l4, $t17);
B9:
$l8 = (namespace\__loadI64($l0 + 40));
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B61; }
F1279::run(((namespace\__loadI32($l0 + 32)) + $l5) & 0xFFFFFFFF, $l1, $l2, $l3, $l4);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
B61:
return;
B8:
namespace\f48(285029302, 12);
namespace\__trap();
B7:
namespace\f48(285029302, 40);
namespace\__trap();
}
}
