<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1105 {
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
$l3 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\f65(($l3 + 32) & 0xFFFFFFFF, $l1);
$l4 = (namespace\__loadI64($l3 + 48));
namespace\__storeI64($l3 + 128, $l4);
namespace\__storeI64($l3 + 120, (namespace\__loadI64($l3 + 40)));
namespace\__storeI64($l3 + 112, (namespace\__loadI64($l3 + 32)));
F284::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 24));
namespace\__storeI64($l3 + 200, $l5);
$l6 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l3 + 192, $l6);
namespace\__storeI64($l3 + 184, (namespace\__loadI64($l3 + 8)));
if ((($l4 < 1))) { goto B29; }
namespace\f64(($l3 + 112) & 0xFFFFFFFF);
B29:
$l7 = ($l0 + 24) & 0xFFFFFFFF;
$t8 = (namespace\f63(1231368, ($l3 + 184) & 0xFFFFFFFF));
if ($t8 === 0) { goto B40; } elseif ($t8 === 1) { goto B39; } elseif ($t8 === 2) { goto B38; } else { goto B37; }
B40:
if ((($l5 < 1))) { goto B45; }
namespace\f64(($l3 + 184) & 0xFFFFFFFF);
B45:
namespace\__storeI328($l0 + 16, 0);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, 0);
namespace\__storeI64($l7, 0);
namespace\__storeI64($l7 + 8, 0);
namespace\__storeI328($l7 + 16, 0);
$l1 = 1;
goto B35;
B39:
if ((($l5 < 1))) { goto B59; }
namespace\f64(($l3 + 184) & 0xFFFFFFFF);
B59:
namespace\__storeI328($l0 + 16, 0);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, 0);
namespace\__storeI64($l7, 0);
namespace\__storeI64($l7 + 8, 0);
namespace\__storeI328($l7 + 16, 0);
$l1 = 2;
goto B35;
B38:
if ((($l5 < 1))) { goto B73; }
namespace\f64(($l3 + 184) & 0xFFFFFFFF);
B73:
$l1 = 0;
namespace\__storeI328($l0 + 16, 0);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, 0);
namespace\__storeI64($l7, 0);
namespace\__storeI64($l7 + 8, 0);
goto B36;
B37:
$l4 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l6;
if ((($l5 < 1))) { goto B87; }
namespace\f64(($l3 + 184) & 0xFFFFFFFF);
B87:
if ((($l4 !== 0))) { goto B92; }
$l1 = 0;
namespace\__storeI328($l0 + 16, 0);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, 0);
namespace\__storeI64($l7, 0);
namespace\__storeI64($l7 + 8, 0);
goto B36;
B92:
namespace\f968(($l3 + 88) & 0xFFFFFFFF, $l1);
$l5 = (namespace\__loadI64($l3 + 104));
$l1 = (namespace\__loadI32($l3 + 88));
$l4 = (namespace\__loadI64($l3 + 96));
if ((($l4 !== 0))) { goto B108; }
namespace\f315($l1, 0, $l5);
$l1 = 0;
namespace\__storeI328($l0 + 16, 0);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, 0);
namespace\__storeI64($l7, 0);
namespace\__storeI64($l7 + 8, 0);
goto B36;
B108:
$l8 = (namespace\__loadF64($l2));
$l9 = (namespace\__loadF64($l2 + 8));
$l10 = (namespace\__loadF64($l2 + 16));
$l11 = (namespace\__loadF64($l2 + 24));
F1122::run(($l3 + 56) & 0xFFFFFFFF, $l1, $l8, $l9, $l10, $l11);
if (((namespace\__loadI328U($l3 + 56)))) { goto B132; }
namespace\__storeI64($l3 + 176, 0);
namespace\__storeI64($l3 + 168, 0);
$l2 = 0;
goto B131;
B132:
namespace\__storeI64($l3 + 176, (namespace\__loadI64($l3 + 72)));
namespace\__storeI64($l3 + 168, (namespace\__loadI64($l3 + 64)));
namespace\__storeI32($l3 + 160, (namespace\__loadI32($l3 + 81)));
namespace\__storeI32($l3 + 163, (namespace\__loadI32($l3 + 84)));
$l2 = (namespace\__loadI328U($l3 + 80));
B131:
if ((($l4 === 1))) { goto B153; }
F1122::run(($l3 + 56) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, $l8, $l9, $l10, $l11);
namespace\f315($l1, $l4, $l5);
if (((namespace\__loadI328U($l3 + 56)))) { goto B158; }
namespace\__storeI64($l3 + 152, 0);
namespace\__storeI64($l3 + 144, 0);
$l1 = 0;
goto B152;
B158:
namespace\__storeI64($l3 + 152, (namespace\__loadI64($l3 + 72)));
namespace\__storeI64($l3 + 144, (namespace\__loadI64($l3 + 64)));
namespace\__storeI32($l3 + 136, (namespace\__loadI32($l3 + 81)));
namespace\__storeI32($l3 + 139, (namespace\__loadI32($l3 + 84)));
$l1 = (namespace\__loadI328U($l3 + 80));
goto B152;
B153:
namespace\f315($l1, 1, $l5);
namespace\__storeI64($l3 + 152, 0);
namespace\__storeI64($l3 + 144, 0);
$l1 = 0;
B152:
if ((($l2 | $l1) & 255)) { goto B184; }
$l1 = 0;
namespace\__storeI328($l0 + 16, 0);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, 0);
namespace\__storeI64($l7, 0);
namespace\__storeI64($l7 + 8, 0);
goto B36;
B184:
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 176)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 168)));
namespace\__storeI328($l0 + 16, $l2);
namespace\__storeI32($l0 + 17, (namespace\__loadI32($l3 + 160)));
namespace\__storeI32($l0 + 20, (namespace\__loadI32($l3 + 163)));
namespace\__storeI64($l7, (namespace\__loadI64($l3 + 144)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l3 + 152)));
namespace\__storeI328($l0 + 40, $l1);
namespace\__storeI32($l0 + 41, (namespace\__loadI32($l3 + 136)));
namespace\__storeI32($l0 + 44, (namespace\__loadI32($l3 + 139)));
$l1 = 3;
goto B35;
B36:
namespace\__storeI328($l7 + 16, $l1);
B35:
namespace\__storeI328($l0 + 48, $l1);
$__bloodpdfEngineG0 = ($l3 + 208) & 0xFFFFFFFF;
}
}
