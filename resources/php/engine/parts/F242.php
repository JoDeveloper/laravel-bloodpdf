<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F242 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\f183(($l3 + 232) & 0xFFFFFFFF, $l1, 1235280);
F247::run(($l3 + 80) & 0xFFFFFFFF, ($l3 + 232) & 0xFFFFFFFF, $l2);
$l4 = (namespace\__loadI64($l3 + 96));
$l5 = (namespace\__loadI64($l3 + 88));
$l6 = (namespace\__loadI32($l3 + 84));
$l2 = (namespace\__loadI32($l3 + 80));
if ((((namespace\__loadI328U($l3 + 232)) < 2))) { goto B20; }
namespace\f179(($l3 + 232) & 0xFFFFFFFF);
B20:
namespace\__storeI32($l3 + 396, $l6);
namespace\__storeI32($l3 + 392, $l2);
namespace\__storeI64($l3 + 408, $l4);
namespace\__storeI64($l3 + 400, $l5);
$l6 = (int)(($l4 < -6917529027641081856));
if ((((($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5) !== 4))) { goto B35; }
if ((((namespace\__loadI32((($l6) ? (($l3 + 392) & 0xFFFFFFFF) : $l2))) === 1701736302))) { goto B34; }
B35:
namespace\__store24($l3 + 368, 0, 9, 1091178);
F191::run(($l3 + 56) & 0xFFFFFFFF, ($l3 + 392) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 72));
namespace\__storeI64($l3 + 224, $l5);
namespace\__storeI64($l3 + 216, (namespace\__loadI64($l3 + 64)));
namespace\__storeI64($l3 + 208, (namespace\__loadI64($l3 + 56)));
if ((($l4 < 1))) { goto B55; }
namespace\f64(($l3 + 392) & 0xFFFFFFFF);
B55:
namespace\f192(($l3 + 208) & 0xFFFFFFFF, ($l3 + 368) & 0xFFFFFFFF);
if ((($l5 < 1))) { goto B61; }
namespace\f64(($l3 + 208) & 0xFFFFFFFF);
B61:
namespace\f187(($l3 + 368) & 0xFFFFFFFF, 1091578, 1, 910964939);
namespace\f188($l0, ($l3 + 368) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l3 + 384)) < 1))) { goto B68; }
namespace\f64(($l3 + 368) & 0xFFFFFFFF);
B68:
namespace\__store24($l3 + 344, 0, 15, 1091002);
F240::run(($l3 + 32) & 0xFFFFFFFF, $l1, 1234272, 1.0);
$l4 = (namespace\__loadI64($l3 + 48));
namespace\__storeI64($l3 + 200, $l4);
namespace\__storeI64($l3 + 192, (namespace\__loadI64($l3 + 40)));
namespace\__storeI64($l3 + 184, (namespace\__loadI64($l3 + 32)));
namespace\f192(($l3 + 184) & 0xFFFFFFFF, ($l3 + 344) & 0xFFFFFFFF);
if ((($l4 < 1))) { goto B87; }
namespace\f64(($l3 + 184) & 0xFFFFFFFF);
B87:
namespace\f187(($l3 + 344) & 0xFFFFFFFF, 1091578, 1, 910964939);
namespace\f188($l0, ($l3 + 344) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l3 + 360)) < 1))) { goto B94; }
namespace\f64(($l3 + 344) & 0xFFFFFFFF);
B94:
namespace\f183(($l3 + 288) & 0xFFFFFFFF, $l1, 1246176);
$l1 = (namespace\__loadI328U($l3 + 288));
if ((($l1 !== 4))) { goto B33; }
$l7 = (F185::run(($l3 + 288) & 0xFFFFFFFF));
if ((($l7 === 0))) { goto B32; }
namespace\f188($l0, 1234320);
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l4))) { goto B31; }
if ((($l4 === 0))) { goto B115; }
if ((($l4 === 64))) { goto B31; }
namespace\f188($l0, 1244616);
B115:
F194::run(($l3 + 128) & 0xFFFFFFFF, ($l3 + 288) & 0xFFFFFFFF, $l4);
$l8 = (namespace\f196(($l3 + 128) & 0xFFFFFFFF, 0.0));
if ((((namespace\__loadI328U($l3 + 128)) < 2))) { goto B125; }
namespace\f179(($l3 + 128) & 0xFFFFFFFF);
B125:
F209::run(($l3 + 8) & 0xFFFFFFFF, $l8);
$l5 = (namespace\__loadI64($l3 + 24));
namespace\__storeI64($l3 + 120, $l5);
namespace\__storeI64($l3 + 112, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l3 + 104, (namespace\__loadI64($l3 + 8)));
namespace\f188($l0, ($l3 + 104) & 0xFFFFFFFF);
if ((($l5 < 1))) { goto B140; }
namespace\f64(($l3 + 104) & 0xFFFFFFFF);
B140:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
B34:
if ((($l4 < 1))) { goto B30; }
namespace\f64(($l3 + 392) & 0xFFFFFFFF);
goto B30;
B33:
if ((($l1 < 2))) { goto B30; }
namespace\f179(($l3 + 288) & 0xFFFFFFFF);
goto B30;
B32:
namespace\f179(($l3 + 288) & 0xFFFFFFFF);
goto B30;
B31:
namespace\f179(($l3 + 288) & 0xFFFFFFFF);
namespace\f188($l0, 1235592);
B30:
$__bloodpdfEngineG0 = ($l3 + 416) & 0xFFFFFFFF;
}
}
