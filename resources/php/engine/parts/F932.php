<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F932 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F928::run($l0, $l1);
namespace\f65(($l4 + 24) & 0xFFFFFFFF, $l2);
$l5 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 144, $l5);
namespace\__storeI64($l4 + 136, (namespace\__loadI64($l4 + 32)));
namespace\__storeI64($l4 + 128, (namespace\__loadI64($l4 + 24)));
F887::run($l4, ($l4 + 128) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l4 + 168, $l6);
namespace\__storeI64($l4 + 160, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l4 + 152, (namespace\__loadI64($l4)));
if ((($l5 < 1))) { goto B24; }
namespace\f64(($l4 + 128) & 0xFFFFFFFF);
B24:
if (((((namespace\f322(($l4 + 152) & 0xFFFFFFFF, 1219504)) & 1) === 0))) { goto B31; }
if ((($l6 < 1))) { goto B30; }
namespace\f64(($l4 + 152) & 0xFFFFFFFF);
goto B30;
B31:
$l7 = 0;
if (((((namespace\f322(($l4 + 152) & 0xFFFFFFFF, 1247288)) & 1) === 0))) { goto B41; }
$l7 = 1;
if (((namespace\f322(($l4 + 152) & 0xFFFFFFFF, 1236176)) & 1)) { goto B41; }
$l7 = 1;
if (((namespace\f322(($l4 + 152) & 0xFFFFFFFF, 1236032)) & 1)) { goto B41; }
$l7 = 1;
if (((namespace\f322(($l4 + 152) & 0xFFFFFFFF, 1235936)) & 1)) { goto B41; }
$l7 = 1;
if (((namespace\f322(($l4 + 152) & 0xFFFFFFFF, 1236512)) & 1)) { goto B41; }
$l7 = 1;
if (((namespace\f322(($l4 + 152) & 0xFFFFFFFF, 1235864)) & 1)) { goto B41; }
$l7 = 1;
if (((namespace\f322(($l4 + 152) & 0xFFFFFFFF, 1236224)) & 1)) { goto B41; }
$l7 = (namespace\f322(($l4 + 152) & 0xFFFFFFFF, 1236416));
B41:
if ((($l6 < 1))) { goto B72; }
namespace\f64(($l4 + 152) & 0xFFFFFFFF);
B72:
if (((($l7 & 1) === 0))) { goto B29; }
B30:
$l7 = ($l4 + 72) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 64, $l5);
namespace\__storeI64($l4 + 56, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 48, (namespace\__loadI64($l1)));
if ((($l5 > 0))) { goto B89; }
if ((($l5 !== -5764607523034234880))) { goto B88; }
B89:
namespace\f73(($l4 + 48) & 0xFFFFFFFF);
B88:
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l7, (namespace\__loadI64($l2)));
$l5 = (namespace\__loadI64($l4 + 88));
if ((($l5 > 0))) { goto B104; }
if ((($l5 !== -5764607523034234880))) { goto B103; }
B104:
namespace\f73($l7);
B103:
namespace\__storeF64($l4 + 120, (namespace\__loadF64($l3 + 72)));
namespace\__storeF64($l4 + 112, (namespace\__loadF64($l3 + 64)));
namespace\__storeF64($l4 + 104, (namespace\__loadF64($l3 + 40)));
namespace\__storeF64($l4 + 96, (namespace\__loadF64($l3 + 8)));
$t42 = namespace\f74($l0, 80, 740776325);
namespace\__copy($__bloodpdfEngineM, $t42, ($l4 + 48) & 0xFFFFFFFF, 80);
B29:
$__bloodpdfEngineG0 = ($l4 + 176) & 0xFFFFFFFF;
}
}
