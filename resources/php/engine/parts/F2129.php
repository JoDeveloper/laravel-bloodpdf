<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2129 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if ((($l3 != (0.0)))) { goto B12; }
if ((($l4 == (0.0)))) { goto B11; }
B12:
$l6 = (namespace\__loadI64($l0 + 4208));
$l7 = ((($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l1;
$l8 = (namespace\__loadI32($l0 + 4200));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l1 & 0xFFFFFFFF);
$l10 = ($l8 + ((($l9 * 136) & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l1))) { goto B27; }
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
if ((((namespace\__loadI328U((($l10 + 133) & 0xFFFFFFFF))) !== 1))) { goto B34; }
if ((((namespace\__loadI32((($l10 + 128) & 0xFFFFFFFF))) === 0))) { goto B33; }
B34:
$l10 = ($l10 + 136) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
B33:
break;
}
$t9 = namespace\__loadF64($l10 + 88);
$l11 = $l3 + $t9;
if ((((namespace\__loadI64($l0 + 4216)) !== 0))) { goto B50; }
namespace\__store24($l5 + 8, 0, $l6, $l8);
F173::run(($l5 + 8) & 0xFFFFFFFF, $l6, $l6, 2565578991);
$l8 = (namespace\__loadI32($l5 + 8));
$l6 = (namespace\__loadI64($l5 + 16));
namespace\__store24($l0 + 4200, (namespace\__loadI64($l5 + 24)), $l6, $l8);
B50:
$l10 = ($l8 + ((($l9 * 136) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeF64((($l10 + 88) & 0xFFFFFFFF), $l11);
$l10 = ($l10 + 96) & 0xFFFFFFFF;
$t15 = namespace\__loadF64($l10);
namespace\__storeF64($l10, $l4 + $t15);
continue 1;
B27:
break;
}
$l7 = (namespace\__loadI64($l0 + 4232));
$l1 = ((($l2 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l2;
$l8 = (namespace\__loadI32($l0 + 4224));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l2 & 0xFFFFFFFF);
$l10 = ($l8 + ((($l9 * 136) & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === $l2))) { goto B11; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((((namespace\__loadI328U((($l10 + 133) & 0xFFFFFFFF))) !== 1))) { goto B93; }
if ((((namespace\__loadI32((($l10 + 128) & 0xFFFFFFFF))) === 0))) { goto B92; }
B93:
$l10 = ($l10 + 136) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
B92:
break;
}
$t23 = namespace\__loadF64($l10 + 88);
$l11 = $l3 + $t23;
if ((((namespace\__loadI64($l0 + 4240)) !== 0))) { goto B109; }
namespace\__store24($l5 + 8, 0, $l7, $l8);
F173::run(($l5 + 8) & 0xFFFFFFFF, $l7, $l7, 2565578991);
$l8 = (namespace\__loadI32($l5 + 8));
$l7 = (namespace\__loadI64($l5 + 16));
namespace\__store24($l0 + 4224, (namespace\__loadI64($l5 + 24)), $l7, $l8);
B109:
$l10 = ($l8 + ((($l9 * 136) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeF64((($l10 + 88) & 0xFFFFFFFF), $l11);
$l10 = ($l10 + 96) & 0xFFFFFFFF;
$t29 = namespace\__loadF64($l10);
namespace\__storeF64($l10, $l4 + $t29);
continue 1;
}
B11:
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
