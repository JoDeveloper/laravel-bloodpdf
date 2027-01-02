<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F319 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__copy($__bloodpdfEngineM, ($l3 + 48) & 0xFFFFFFFF, $l1, 144);
F320::run(($l3 + 48) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64((($l2 + 136) & 0xFFFFFFFF)));
$t1 = namespace\__loadI64((($l2 + 128) & 0xFFFFFFFF));
if (((((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t1) === 0))) { goto B7; }
$l4 = (namespace\__loadI64($l2 + 136));
namespace\__storeI64($l3 + 40, $l4);
namespace\__storeI64($l3 + 32, (namespace\__loadI64($l2 + 128)));
namespace\__storeI64($l3 + 24, (namespace\__loadI64($l2 + 120)));
if ((($l4 > 0))) { goto B21; }
if ((($l4 !== -5764607523034234880))) { goto B20; }
B21:
namespace\f115(($l3 + 24) & 0xFFFFFFFF);
B20:
if ((((namespace\__loadI64($l3 + 64)) < 1))) { goto B29; }
namespace\f64(($l3 + 48) & 0xFFFFFFFF);
B29:
namespace\__storeI64($l3 + 64, (namespace\__loadI64($l3 + 40)));
namespace\__storeI64($l3 + 56, (namespace\__loadI64($l3 + 32)));
namespace\__storeI64($l3 + 48, (namespace\__loadI64($l3 + 24)));
B7:
$l4 = (namespace\__loadI64((($l2 + 160) & 0xFFFFFFFF)));
$t14 = namespace\__loadI64((($l2 + 152) & 0xFFFFFFFF));
if (((((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t14) === 0))) { goto B42; }
$l4 = (namespace\__loadI64($l2 + 160));
namespace\__storeI64($l3 + 16, $l4);
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l2 + 152)));
namespace\__storeI64($l3, (namespace\__loadI64($l2 + 144)));
if ((($l4 > 0))) { goto B56; }
if ((($l4 !== -5764607523034234880))) { goto B55; }
B56:
namespace\f115($l3);
B55:
$l2 = ($l3 + 72) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l3 + 88)) < 1))) { goto B65; }
namespace\f64($l2);
B65:
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l2, (namespace\__loadI64($l3)));
B42:
$l4 = (namespace\__loadI64($l3 + 160));
$t27 = namespace\__loadI64($l3 + 152);
if (((((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t27) !== 0))) { goto B78; }
if ((($l4 < 1))) { goto B84; }
namespace\f64(($l3 + 144) & 0xFFFFFFFF);
B84:
namespace\__store24($l3 + 144, 0, 14, 1089070);
B78:
$l4 = (namespace\__loadI64($l3 + 184));
$t31 = namespace\__loadI64($l3 + 176);
if (((((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t31) !== 0))) { goto B94; }
if ((($l4 < 1))) { goto B100; }
namespace\f64(($l3 + 168) & 0xFFFFFFFF);
B100:
namespace\__store24($l3 + 168, 0, 27, 1090114);
B94:
namespace\__copy($__bloodpdfEngineM, $l0, ($l3 + 48) & 0xFFFFFFFF, 144);
$__bloodpdfEngineG0 = ($l3 + 192) & 0xFFFFFFFF;
}
}
