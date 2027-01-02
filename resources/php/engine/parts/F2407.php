<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2407 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI32($l0));
$l4 = 0;
$l5 = (namespace\__loadI64($l0 + 8));
$l6 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B16; }
$l7 = (\is_int($v64 = $l6 - $l4) ? $v64 : namespace\__sub64($l6, $l4));
$l8 = namespace\__add64(((($l7 >> 1) & 9223372036854775807)), $l4);
if ((!(($l8 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B15; }
$l9 = ($l8 & 0xFFFFFFFF);
$l10 = (namespace\__loadI32((($l3 + ((($l9 * 12) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l1 >= $l10))) { goto B25; }
$l6 = $l8;
continue 1;
B25:
if ((($l1 <= $l10))) { goto B34; }
$l4 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
B34:
break;
}
if ((((namespace\__loadI64($l0 + 16)) === 0))) { goto B44; }
$l6 = $l5;
goto B43;
B44:
$l6 = $l5;
if ((!namespace\__ltu64(((\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1))), $l5))) { goto B42; }
namespace\__store24($l2 + 8, 0, $l5, $l3);
F1913::run(($l2 + 8) & 0xFFFFFFFF, $l5, $l5, 3619796181);
$l3 = (namespace\__loadI32($l2 + 8));
$l6 = (namespace\__loadI64($l2 + 16));
namespace\__store24($l0, (namespace\__loadI64($l2 + 24)), $l6, $l3);
B43:
$l1 = ($l3 + ((($l9 * 12) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = namespace\__add64((namespace\__add64($l4, ((($l7 >> 1) & 9223372036854775807)))), 1);
$l10 = ($l3 + (namespace\__mul32((($l4 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B42; }
$l8 = (namespace\__loadI64($l10));
namespace\__storeI32($l1 + 8, (namespace\__loadI32($l10 + 8)));
namespace\__storeI64($l1, $l8);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l10 = ($l10 + 12) & 0xFFFFFFFF;
$l1 = ($l1 + 12) & 0xFFFFFFFF;
continue 1;
}
B42:
$l4 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B16; }
namespace\__storeI64($l0 + 8, $l4);
B16:
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
B15:
namespace\f48(1809898090, 19);
namespace\__trap();
}
}
