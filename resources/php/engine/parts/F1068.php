<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1068 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\f65(($l3 + 32) & 0xFFFFFFFF, $l1);
$l4 = (namespace\__loadI64($l3 + 48));
namespace\__storeI64($l3 + 128, $l4);
namespace\__storeI64($l3 + 120, (namespace\__loadI64($l3 + 40)));
namespace\__storeI64($l3 + 112, (namespace\__loadI64($l3 + 32)));
F884::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 24));
namespace\__storeI64($l3 + 168, $l5);
$l6 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l3 + 160, $l6);
namespace\__storeI64($l3 + 152, (namespace\__loadI64($l3 + 8)));
if ((($l4 < 1))) { goto B31; }
namespace\f64(($l3 + 112) & 0xFFFFFFFF);
B31:
$l7 = ($l0 + 24) & 0xFFFFFFFF;
$t8 = (namespace\f63(1221488, ($l3 + 152) & 0xFFFFFFFF));
if ($t8 === 0) { goto B42; } elseif ($t8 === 1) { goto B41; } elseif ($t8 === 2) { goto B40; } else { goto B39; }
B42:
if ((($l5 < 1))) { goto B47; }
namespace\f64(($l3 + 152) & 0xFFFFFFFF);
B47:
namespace\__storeI328($l0 + 16, 0);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, 0);
namespace\__storeI64($l7, 0);
namespace\__storeI64($l7 + 8, 0);
namespace\__storeI328($l7 + 16, 0);
$l1 = 1;
goto B37;
B41:
if ((($l5 < 1))) { goto B61; }
namespace\f64(($l3 + 152) & 0xFFFFFFFF);
B61:
namespace\__storeI328($l0 + 16, 0);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, 0);
namespace\__storeI64($l7, 0);
namespace\__storeI64($l7 + 8, 0);
namespace\__storeI328($l7 + 16, 0);
$l1 = 2;
goto B37;
B40:
if ((($l5 < 1))) { goto B75; }
namespace\f64(($l3 + 152) & 0xFFFFFFFF);
B75:
$l1 = 0;
namespace\__storeI328($l0 + 16, 0);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, 0);
namespace\__storeI64($l7, 0);
namespace\__storeI64($l7 + 8, 0);
goto B38;
B39:
$l4 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l6;
if ((($l5 < 1))) { goto B89; }
namespace\f64(($l3 + 152) & 0xFFFFFFFF);
B89:
if ((($l4 !== 0))) { goto B94; }
$l1 = 0;
namespace\__storeI328($l0 + 16, 0);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, 0);
namespace\__storeI64($l7, 0);
namespace\__storeI64($l7 + 8, 0);
goto B38;
B94:
namespace\f931(($l3 + 88) & 0xFFFFFFFF, $l1);
$l5 = (namespace\__loadI64($l3 + 104));
$l1 = (namespace\__loadI32($l3 + 88));
$l4 = (namespace\__loadI64($l3 + 96));
if ((($l4 !== 0))) { goto B110; }
namespace\f346($l1, 0, $l5);
$l1 = 0;
namespace\__storeI328($l0 + 16, 0);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, 0);
namespace\__storeI64($l7, 0);
namespace\__storeI64($l7 + 8, 0);
goto B38;
B110:
$l8 = (namespace\__loadF64($l2));
$l9 = (namespace\__loadF64($l2 + 8));
$l10 = (namespace\__loadF64($l2 + 16));
$l11 = (namespace\__loadF64($l2 + 24));
F1085::run(($l3 + 56) & 0xFFFFFFFF, $l1, $l8, $l9, $l10, $l11);
if ((((namespace\__loadI328U($l3 + 56)) === 1))) { goto B134; }
$l12 = 0.0;
$l2 = 0;
$l13 = 0.0;
goto B133;
B134:
namespace\__storeI32($l3 + 144, (namespace\__loadI32($l3 + 81)));
namespace\__storeI32($l3 + 147, (namespace\__loadI32($l3 + 84)));
$l13 = (namespace\__loadF64($l3 + 72));
$l12 = (namespace\__loadF64($l3 + 64));
$l2 = (namespace\__loadI328U($l3 + 80));
B133:
if ((($l4 === 1))) { goto B156; }
F1085::run(($l3 + 56) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, $l8, $l9, $l10, $l11);
namespace\f346($l1, $l4, $l5);
if ((((namespace\__loadI328U($l3 + 56)) === 0))) { goto B155; }
namespace\__storeI32($l3 + 136, (namespace\__loadI32($l3 + 81)));
namespace\__storeI32($l3 + 139, (namespace\__loadI32($l3 + 84)));
$l8 = (namespace\__loadF64($l3 + 72));
$l9 = (namespace\__loadF64($l3 + 64));
$l1 = (namespace\__loadI328U($l3 + 80));
goto B154;
B156:
namespace\f346($l1, 1, $l5);
B155:
$l9 = 0.0;
$l1 = 0;
$l8 = 0.0;
B154:
if ((($l2 | $l1) & 255)) { goto B182; }
$l1 = 0;
namespace\__storeI328($l0 + 16, 0);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, 0);
namespace\__storeI64($l7, 0);
namespace\__storeI64($l7 + 8, 0);
goto B38;
B182:
namespace\__storeF64($l0, $l12);
namespace\__storeF64($l0 + 24, $l9);
namespace\__storeI328($l0 + 16, $l2);
namespace\__storeI32($l0 + 17, (namespace\__loadI32($l3 + 144)));
namespace\__storeI32($l0 + 20, (namespace\__loadI32($l3 + 147)));
namespace\__storeI328($l0 + 40, $l1);
namespace\__storeI32($l0 + 41, (namespace\__loadI32($l3 + 136)));
namespace\__storeI32($l0 + 44, (namespace\__loadI32($l3 + 139)));
namespace\__storeF64($l0 + 8, $l13);
namespace\__storeF64($l0 + 32, $l8);
$l1 = 3;
goto B37;
B38:
namespace\__storeI328($l7 + 16, $l1);
B37:
namespace\__storeI328($l0 + 48, $l1);
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
}
}
