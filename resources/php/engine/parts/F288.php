<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F288 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65(($l2 + 104) & 0xFFFFFFFF, $l1);
$l3 = (namespace\__loadI64($l2 + 120));
namespace\__storeI64($l2 + 216, $l3);
$l4 = (namespace\__loadI64($l2 + 112));
namespace\__storeI64($l2 + 208, $l4);
namespace\__storeI32($l2 + 204, (namespace\__loadI32($l2 + 108)));
$l5 = (namespace\__loadI32($l2 + 104));
namespace\__storeI32($l2 + 200, $l5);
$l6 = (($l3 >> 56) & 255);
$l1 = (int)(($l3 < -6917529027641081856));
if ((namespace\__ltu64((($l1) ? ($l6 & 30) : $l4), 2))) { goto B23; }
$l5 = ($l1) ? (($l2 + 200) & 0xFFFFFFFF) : $l5;
$l4 = ($l1) ? ($l6 & 31) : $l4;
$l1 = (namespace\__loadI328U((((($l5 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF)));
$l7 = (namespace\__loadI328U($l5));
if ((($l7 !== 34))) { goto B33; }
if (((($l1 & 255) === 34))) { goto B32; }
goto B23;
B33:
if ((($l7 !== 39))) { goto B23; }
if (((($l1 & 255) !== 39))) { goto B23; }
B32:
namespace\__storeI32($l2 + 132, 0);
namespace\__storeI32($l2 + 128, $l5);
namespace\__storeI64($l2 + 144, (($l3 === 0)) ? 0 : -5764607523034234880);
namespace\__storeI64($l2 + 136, $l4);
namespace\f521(($l2 + 56) & 0xFFFFFFFF, ($l2 + 128) & 0xFFFFFFFF, 1, (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1)), 1, 1305917149);
namespace\__storeI64($l2 + 192, (namespace\__loadI64($l2 + 72)));
namespace\__storeI64($l2 + 184, (namespace\__loadI64($l2 + 64)));
namespace\__storeI64($l2 + 176, (namespace\__loadI64($l2 + 56)));
namespace\f65(($l2 + 32) & 0xFFFFFFFF, ($l2 + 176) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 48));
namespace\__storeI64($l2 + 168, $l3);
namespace\__storeI64($l2 + 160, (namespace\__loadI64($l2 + 40)));
namespace\__storeI64($l2 + 152, (namespace\__loadI64($l2 + 32)));
if ((((namespace\__loadI64($l2 + 216)) < 1))) { goto B66; }
namespace\f64(($l2 + 200) & 0xFFFFFFFF);
B66:
F1720::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 152) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 24));
$l6 = (namespace\__loadI64($l2 + 16));
$l1 = (namespace\__loadI32($l2 + 8));
if ((($l3 < 1))) { goto B21; }
$l5 = ($l2 + 152) & 0xFFFFFFFF;
goto B22;
B23:
F1720::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 200) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 96));
$l6 = (namespace\__loadI64($l2 + 88));
$l1 = (namespace\__loadI32($l2 + 80));
if ((($l3 < 1))) { goto B21; }
$l5 = ($l2 + 200) & 0xFFFFFFFF;
B22:
namespace\f64($l5);
B21:
namespace\__storeI32($l0, $l1);
namespace\__storeI64($l0 + 8, $l6);
namespace\__storeI64($l0 + 16, $l4);
$__bloodpdfEngineG0 = ($l2 + 224) & 0xFFFFFFFF;
}
}
