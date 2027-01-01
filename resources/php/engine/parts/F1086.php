<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1086 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
namespace\__fill($__bloodpdfEngineM, ($l3 + 112) & 0xFFFFFFFF, 0, 48);
namespace\__fill($__bloodpdfEngineM, ($l3 + 32) & 0xFFFFFFFF, 0, 48);
F1024::run(($l3 + 8) & 0xFFFFFFFF, $l1, 47);
$l5 = (namespace\__loadI64($l3 + 24));
$l1 = (namespace\__loadI32($l3 + 8));
$l6 = (namespace\__loadI64($l3 + 16));
if (((((int)(($l6 === 0))) === 0))) { goto B28; }
namespace\f346($l1, 0, $l5);
goto B27;
B28:
F1924::run(($l3 + 112) & 0xFFFFFFFF, $l1, $l2);
$l7 = (namespace\__loadI64($l3 + 152));
$l4 = (namespace\__loadI32($l3 + 136));
$l8 = (namespace\__loadI64($l3 + 128));
$l9 = (namespace\__loadI32($l3 + 112));
$l10 = (namespace\__loadI64($l3 + 120));
if ((($l10 !== 0))) { goto B45; }
if ((($l7 === 0))) { goto B50; }
namespace\f85($l4);
B50:
if ((($l8 === 0))) { goto B55; }
namespace\f85($l9);
B55:
namespace\f346($l1, $l6, $l5);
$l4 = 0;
goto B27;
B45:
$l11 = (namespace\__loadI64($l3 + 144));
F1925::run(($l3 + 80) & 0xFFFFFFFF, $l9, $l10);
if ((($l8 === 0))) { goto B67; }
namespace\f85($l9);
B67:
$l12 = (namespace\__loadF64($l3 + 104));
$l13 = (namespace\__loadF64($l3 + 96));
$l14 = (namespace\__loadF64($l3 + 88));
$l15 = (namespace\__loadF64($l3 + 80));
$l8 = (F1926::run((($l11 === 0)) ? 1299072 : $l4, $l11));
if ((($l7 === 0))) { goto B82; }
namespace\f85($l4);
B82:
if ((($l6 === 1))) { goto B89; }
F1924::run(($l3 + 32) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, $l2);
namespace\f346($l1, $l6, $l5);
$l5 = (namespace\__loadI64($l3 + 72));
$l1 = (namespace\__loadI32($l3 + 56));
$l6 = (namespace\__loadI64($l3 + 48));
$l4 = (namespace\__loadI32($l3 + 32));
$l11 = (namespace\__loadI64($l3 + 40));
if ((($l11 === 0))) { goto B102; }
$l7 = (namespace\__loadI64($l3 + 64));
F1925::run(($l3 + 80) & 0xFFFFFFFF, $l4, $l11);
if ((($l6 === 0))) { goto B110; }
namespace\f85($l4);
B110:
$l16 = (namespace\__loadF64($l3 + 104));
$l17 = (namespace\__loadF64($l3 + 96));
$l18 = (namespace\__loadF64($l3 + 88));
$l19 = (namespace\__loadF64($l3 + 80));
$l6 = (F1926::run((($l7 === 0)) ? 1299072 : $l1, $l7));
if ((($l5 === 0))) { goto B125; }
namespace\f85($l1);
B125:
namespace\__storeI64($l0 + 64, $l6);
namespace\__storeI64($l0 + 56, $l8);
namespace\__storeF64($l0 + 32, $l12);
namespace\__storeF64($l0 + 24, $l13);
namespace\__storeF64($l0 + 16, $l14);
namespace\__storeF64($l0 + 8, $l15);
namespace\__storeF32($l0 + 52, namespace\__f32($l16));
namespace\__storeF32($l0 + 48, namespace\__f32($l17));
namespace\__storeF32($l0 + 44, namespace\__f32($l18));
namespace\__storeF32($l0 + 40, namespace\__f32($l19));
goto B87;
B102:
if ((($l5 === 0))) { goto B142; }
namespace\f85($l1);
B142:
if ((($l6 === 0))) { goto B88; }
namespace\f85($l4);
goto B88;
B89:
namespace\f346($l1, 1, $l5);
B88:
namespace\__storeI64($l0 + 64, 0);
namespace\__storeI64($l0 + 56, $l8);
namespace\__storeI64($l0 + 48, -4647714812233515008);
namespace\__storeI64($l0 + 40, -4647714812233515008);
namespace\__storeF64($l0 + 32, $l12);
namespace\__storeF64($l0 + 24, $l13);
namespace\__storeF64($l0 + 16, $l14);
namespace\__storeF64($l0 + 8, $l15);
B87:
$l4 = 1;
B27:
namespace\__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 160) & 0xFFFFFFFF;
}
}
