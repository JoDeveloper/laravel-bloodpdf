<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1909 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l23 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l23;
if (((($l12 & 255) !== 3))) { goto B15; }
$l24 = 0;
if ((namespace\__ltu64(((\is_int($v64 = $l20 + -9) ? $v64 : namespace\__add64($l20, -9))), -8))) { goto B12; }
$l25 = (namespace\f256($l2, $l3, $l19));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B14; }
$t4 = namespace\__loadI3216U((((($l9 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
if (((((F277::run($l2, $l3, namespace\__add64($l13, ($l25 & 65535)), $l4, $t4)) & 255) === 0))) { goto B12; }
goto B13;
B15:
$l24 = 0;
if (((($l20 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B13; }
goto B12;
B14:
namespace\f48(538695367, 30);
namespace\__trap();
B13:
$l26 = ($l0 + 8) & 0xFFFFFFFF;
$l27 = (($l12 & 255) + 4294967295) & 0xFFFFFFFF;
$l28 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === 0))) { goto B42; }
F1913::run(($l23 + 32) & 0xFFFFFFFF, $l1, $l2, $l3, $l5, $l6, $l7, $l8, $l9, $l10, $l28);
$l24 = 0;
if ((((namespace\__loadI64($l23 + 32)) !== 1))) { goto B12; }
$l28 = (namespace\__loadI64($l23 + 40));
if ((!(($l28 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B52; }
$l25 = (namespace\__loadI3216U((((($l9 + (namespace\__mul32((($l28 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF)));
$l29 = (namespace\f256($l2, $l3, $l17));
$t15 = $l27;
if ($t15 === 0) { goto B64; } elseif ($t15 === 1) { goto B63; } else { goto B62; }
B64:
if (((($l25 & 65535) !== ($l29 & 65535)))) { goto B12; }
goto B61;
B63:
if (((((F1905::run($l2, $l3, $l14, $l4, $l25)) & 65535) !== ($l29 & 65535)))) { goto B12; }
goto B61;
B62:
if (((((F277::run($l2, $l3, namespace\__add64($l13, ($l29 & 65535)), $l4, $l25)) & 255) === 0))) { goto B12; }
B61:
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1));
$l17 = (\is_int($v64 = $l17 + 2) ? $v64 : namespace\__add64($l17, 2));
continue 1;
B52:
break;
}
namespace\f48(538695367, 63);
namespace\__trap();
B42:
namespace\__storeI64($l23 + 48, $l11);
$l25 = ((($l23 + 48) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
namespace\__fill($__bloodpdfEngineM, $l25, 0, 56);
$l18 = 0;
$l30 = $l12 & 255;
$l17 = ((int)(($l30 === 3)));
$l28 = (\is_int($v64 = $l20 - $l17) ? $v64 : namespace\__sub64($l20, $l17));
$l14 = ((($l20 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN))) ? 0 : $l28;
$l17 = namespace\__add64($l19, ($l17 << (1 & 63)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l28 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
if ((($l14 !== $l18))) { goto B103; }
$l27 = (($l12 & 255) + 4294967295) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === 0))) { goto B107; }
F1911::run($l23, $l1, $l2, $l3, $l5, $l6, $l7, $l8, $l9, $l10, (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1)));
$l24 = 0;
if ((((namespace\__loadI64($l23)) !== 1))) { goto B12; }
$l11 = (namespace\__loadI64($l23 + 8));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B117; }
$l25 = (namespace\__loadI3216U((((($l9 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF)));
$l29 = (namespace\f256($l2, $l3, $l21));
$t29 = $l27;
if ($t29 === 0) { goto B129; } elseif ($t29 === 1) { goto B128; } else { goto B127; }
B129:
if (((($l25 & 65535) !== ($l29 & 65535)))) { goto B12; }
goto B126;
B128:
if (((((F1905::run($l2, $l3, $l16, $l4, $l25)) & 65535) !== ($l29 & 65535)))) { goto B12; }
goto B126;
B127:
if (((((F277::run($l2, $l3, namespace\__add64($l13, ($l29 & 65535)), $l4, $l25)) & 255) === 0))) { goto B12; }
B126:
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l21 = (\is_int($v64 = $l21 + 2) ? $v64 : namespace\__add64($l21, 2));
continue 1;
B117:
break;
}
namespace\f48(538695367, 234);
namespace\__trap();
B107:
namespace\__copy($__bloodpdfEngineM, $l26, ($l23 + 48) & 0xFFFFFFFF, 64);
namespace\__storeI64($l0 + 72, $l28);
$l24 = 1;
goto B12;
B103:
F1911::run(($l23 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l5, $l6, $l7, $l8, $l9, $l10, (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1)));
$l24 = 0;
if ((((namespace\__loadI64($l23 + 16)) !== 1))) { goto B12; }
$l11 = (namespace\__loadI64($l23 + 24));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B165; }
$l29 = (namespace\__loadI3216U((((($l9 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF)));
$l27 = (namespace\f256($l2, $l3, $l17));
$t41 = ($l30 + 4294967295) & 0xFFFFFFFF;
if ($t41 === 0) { goto B177; } elseif ($t41 === 1) { goto B176; } else { goto B175; }
B177:
if (((($l29 & 65535) !== ($l27 & 65535)))) { goto B12; }
goto B174;
B176:
if (((((F1905::run($l2, $l3, $l15, $l4, $l29)) & 65535) !== ($l27 & 65535)))) { goto B12; }
goto B174;
B175:
if (((((F277::run($l2, $l3, namespace\__add64($l13, ($l27 & 65535)), $l4, $l29)) & 255) === 0))) { goto B12; }
B174:
if ((($l18 === 7))) { goto B99; }
namespace\__storeI64($l25, $l11);
$l25 = ($l25 + 8) & 0xFFFFFFFF;
$l17 = (\is_int($v64 = $l17 + 2) ? $v64 : namespace\__add64($l17, 2));
$l18 = $l28;
continue 1;
B165:
break;
}
namespace\f48(538695367, 153);
namespace\__trap();
B99:
namespace\f48(538695367, 200);
namespace\__trap();
B12:
namespace\__storeI328($l0, $l24);
$__bloodpdfEngineG0 = ($l23 + 112) & 0xFFFFFFFF;
}
}
