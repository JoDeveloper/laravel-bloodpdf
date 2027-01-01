<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1990 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l8 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
namespace\__zero24($l8 + 72);
$l9 = ((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l3 : $l2;
$l10 = $l3;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l9))) { goto B37; }
namespace\f931($l8, ($l1 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l15 = (namespace\__loadI64($l8 + 16));
$l16 = (namespace\__loadI32($l8));
$l17 = (namespace\__loadI64($l8 + 8));
if ((($l17 !== 0))) { goto B46; }
namespace\f346($l16, 0, $l15);
continue 1;
B46:
$l18 = (F1098::run($l16, $l4));
$t6 = (($l18 & 0xFFFFFFFF)) & 255;
if ($t6 === 0) { goto B56; } elseif ($t6 === 1) { goto B55; } else { goto B54; }
B56:
if ((($l17 !== 1))) { goto B54; }
if ((((namespace\__loadI64($l8 + 80)) === 0))) { goto B36; }
if (($l13 & 1)) { goto B35; }
F1994::run(($l8 + 48) & 0xFFFFFFFF, $l16, $l6, $l5);
namespace\f346($l16, 1, $l15);
$l13 = 0;
if ((((namespace\__loadI328U($l8 + 48)) !== 1))) { continue 1; }
$l11 = (namespace\__loadF64($l8 + 64));
$l14 = ((int)(($l11 != (0.0)))) | $l14;
$l13 = 1;
$l12 = (namespace\__loadF64($l8 + 56));
continue 1;
B55:
$l19 = (((($l18 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
if ((($l17 !== 1))) { goto B34; }
namespace\f346($l16, 1, $l15);
$l20 = (namespace\f74(($l8 + 72) & 0xFFFFFFFF, 40, 4079906685));
namespace\__storeI64($l20 + 8, 0);
namespace\__storeI64($l20, 0);
namespace\__storeI328($l20 + 38, $l13 & 1);
namespace\__storeI3216($l20 + 36, 256);
namespace\__storeI32($l20 + 32, $l19);
namespace\__storeF64($l20 + 24, $l11);
namespace\__storeF64($l20 + 16, $l12);
$l13 = 0;
continue 1;
B54:
namespace\f346($l16, $l17, $l15);
continue 1;
B37:
$l18 = (namespace\__loadI64($l8 + 80));
if ((((1 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B103; }
if ((((namespace\__loadI64($l8 + 88)) === 0))) { goto B108; }
namespace\f85((namespace\__loadI6432U($l8 + 72)));
B108:
namespace\__zero24($l0);
goto B102;
B103:
$l20 = (namespace\__loadI32($l8 + 72));
namespace\__storeI328($l20 + 37, 0);
$l21 = ($l20 + (namespace\__mul32((($l18 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l22 = ($l21 + 4294967293) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l22)) !== 1))) { goto B123; }
namespace\__storeI328($l22, 0);
namespace\__storeI64((($l21 + 4294967256) & 0xFFFFFFFF), 4607182418800017408);
B123:
$l21 = (F1991::run($l1, $l2, $l3)) & 255;
if ((($l21 === 0))) { goto B132; }
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1));
$l20 = ($l20 + 76) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === 0))) { goto B132; }
namespace\__storeI328($l20, $l21);
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1));
$l20 = ($l20 + 40) & 0xFFFFFFFF;
continue 1;
}
B132:
if ((((int)(($l21 !== 0))) & $l7)) { goto B149; }
if ((((($l14 ^ 1) & 1) === 0))) { goto B149; }
F910::run(($l8 + 72) & 0xFFFFFFFF, 1.0);
B149:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l8 + 88)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l8 + 80)));
namespace\__storeI64($l0, (namespace\__loadI64($l8 + 72)));
B102:
$__bloodpdfEngineG0 = ($l8 + 96) & 0xFFFFFFFF;
return;
B36:
namespace\f346($l16, 1, $l15);
continue 1;
B35:
namespace\f346($l16, 1, $l15);
$l13 = 1;
continue 1;
B34:
$l21 = ($l16 + 24) & 0xFFFFFFFF;
$l23 = namespace\__add64((((($l17 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN))) ? $l17 : 3), -1);
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === $l18))) { goto B176; }
F1994::run(($l8 + 24) & 0xFFFFFFFF, $l21, $l6, $l5);
$l24 = (namespace\__loadF64($l8 + 32));
$l25 = (namespace\__loadF64($l8 + 40));
$l26 = (namespace\__loadI328U($l8 + 24));
$l20 = (namespace\f74(($l8 + 72) & 0xFFFFFFFF, 40, 4079906685));
$l22 = $l13 & ((int)(($l18 === 0)));
namespace\__storeI328($l20 + 38, $l22);
$l26 = (int)(($l26 !== 1));
namespace\__storeI328($l20 + 37, $l26);
namespace\__storeI328($l20 + 36, 0);
namespace\__storeI32($l20 + 32, $l19);
namespace\__storeF64($l20 + 24, ($l22) ? $l11 : (0.0));
namespace\__storeF64($l20 + 16, ($l22) ? $l12 : (0.0));
$l25 = ($l26) ? (0.0) : $l25;
namespace\__storeF64($l20 + 8, $l25);
namespace\__storeF64($l20, ($l26) ? (0.0) : $l24);
$l21 = ($l21 + 24) & 0xFFFFFFFF;
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
$l14 = ((int)(($l25 != (0.0)))) | $l14;
continue 1;
}
B176:
namespace\f346($l16, $l17, $l15);
$l13 = 0;
continue 1;
}
}
}
