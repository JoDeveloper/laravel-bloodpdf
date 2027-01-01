<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1696 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 480) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
if (($addr = $l2 + 3038) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l2 + 3040) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l2 + 3039) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\ord($__bloodpdfEngineM[$addr]));
if (($l9)) { goto B30; }
$l10 = 0;
$l11 = 1;
if (((((($l8 + 4294967295) & 0xFFFFFFFF) & 255) < 3))) { goto B28; }
if (((($l7 & 255) === 0))) { goto B29; }
if (((($l8 & 255) === 0))) { goto B28; }
$l11 = (namespace\__loadI328U($l2 + 3047));
goto B28;
B30:
$l10 = 0;
$l11 = 1;
if (($l8 & 255)) { goto B28; }
if ((($l9 !== 4))) { goto B28; }
$l11 = 1;
$l10 = (namespace\__loadI328U($l2 + 3047)) ^ 1;
goto B28;
B29:
if (($addr = $l2 + 3047) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\ord($__bloodpdfEngineM[$addr]));
if (($l8 & 255)) { goto B28; }
if (((($l11 & 1) === 0))) { goto B64; }
$l10 = $l11 ^ 1;
$l11 = 1;
goto B28;
B64:
namespace\__storeI328($l0, 0);
goto B27;
B28:
$l12 = $l1;
$l13 = (namespace\__loadI328U($l1 + 102));
$l14 = (namespace\__loadI32($l1 + 92));
$l15 = ((int)(($l13 === 6))) & (((int)(($l14 !== 4294967295))) & ((int)((($l14 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))));
if ((($l15 !== 1))) { goto B75; }
$l12 = ($l4 + ((($l14 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = ((namespace\__loadI328U((($l12 + 152) & 0xFFFFFFFF)))) ? (($l12 + 160) & 0xFFFFFFFF) : $l1;
B75:
F1547::run(($l6 + 448) & 0xFFFFFFFF, $l12);
$t18 = namespace\__loadI64($l3 + 136);
$l12 = (namespace\__loadI32($l1 + 88));
if ((!(($l12 ^ \PHP_INT_MIN) < ($t18 ^ \PHP_INT_MIN)))) { goto B95; }
$l3 = ((namespace\__loadI32($l3 + 128)) + ((($l12 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l6 + 352) & 0xFFFFFFFF, $l3, 96);
$t22 = namespace\__loadF64($l6 + 464);
$t23 = namespace\__loadF64($l6 + 472);
F1548::run(($l6 + 288) & 0xFFFFFFFF, ($l2 + 760) & 0xFFFFFFFF, $t22, $t23);
if ((($l13 !== 6))) { goto B108; }
if ((((namespace\__loadI328U($l2 + 3079)) === 0))) { goto B108; }
namespace\__storeI64($l6 + 280, (namespace\__loadI64($l6 + 472)));
namespace\__storeI64($l6 + 272, (namespace\__loadI64($l6 + 464)));
namespace\__storeI64($l6 + 264, (namespace\__loadI64($l6 + 456)));
namespace\__storeI64($l6 + 256, (namespace\__loadI64($l6 + 448)));
namespace\__copy($__bloodpdfEngineM, ($l6 + 192) & 0xFFFFFFFF, ($l6 + 288) & 0xFFFFFFFF, 64);
goto B107;
B108:
$l3 = ($l3 + 64) & 0xFFFFFFFF;
F1550::run($l6, ($l6 + 448) & 0xFFFFFFFF, $l3);
namespace\__storeI64($l6 + 280, (namespace\__loadI64($l6 + 24)));
namespace\__storeI64($l6 + 272, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l6 + 264, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l6 + 256, (namespace\__loadI64($l6)));
F1402::run(($l6 + 192) & 0xFFFFFFFF, ($l6 + 288) & 0xFFFFFFFF, $l3);
B107:
if ((($l15 === 0))) { goto B137; }
if ((((namespace\__loadI328U((((($l4 + ((($l14 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 152) & 0xFFFFFFFF))) === 0))) { goto B137; }
$t38 = namespace\__loadI64($l1 + 40);
$l5 = (\is_int($v64 = $t38 + 1) ? $v64 : namespace\__add64($t38, 1));
$l3 = 102;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if ((($l5 === 0))) { goto B146; }
$l14 = (namespace\__loadI328U((((namespace\__loadI32($l1 + 32)) + $l3) & 0xFFFFFFFF)));
if ((($l14 > 10))) { goto B153; }
if ((((1 << ($l14 & 31)) & 0xFFFFFFFF) & 1408)) { goto B152; }
B153:
$l3 = ($l3 + 104) & 0xFFFFFFFF;
if ((($l14 !== 9))) { continue 1; }
B152:
break;
}
if ((((namespace\__loadF64($l6 + 272)) <= (0.0)))) { goto B146; }
if (((((int)(((namespace\__loadF64($l6 + 280)) <= (0.0)))) === 0))) { goto B137; }
B146:
namespace\__storeI328($l0, 0);
goto B27;
B137:
$l14 = ($l6 + 128) & 0xFFFFFFFF;
$l1 = 1;
$l3 = 1;
if ((($l9 === 4))) { goto B181; }
$l3 = 0;
if (((($l7 & 255) === 4))) { goto B94; }
B181:
if (((($l8 & 255) === 4))) { goto B91; }
$l1 = 0;
if (((($l7 & 255) !== 4))) { goto B92; }
goto B93;
B95:
namespace\f48(119430884, 118);
namespace\__trap();
B94:
$l3 = (int)(((($l9 | $l8) & 255) === 0));
$l1 = 1;
if (((($l8 & 255) === 4))) { goto B91; }
B93:
$l1 = (int)(((($l9 | $l8) & 255) === 0));
B92:
if (($l3)) { goto B91; }
$l9 = 0;
if ((($l1 === 0))) { goto B90; }
B91:
$l8 = (namespace\__loadI328U($l2 + 3043));
if ((((namespace\__loadF64($l2 + 2800)) > (0.0)))) { goto B89; }
if ((($l8 !== 1))) { goto B89; }
$l9 = $l1;
B90:
namespace\__storeI64($l6 + 120, (namespace\__loadI64($l6 + 280)));
namespace\__storeI64($l6 + 112, (namespace\__loadI64($l6 + 272)));
namespace\__storeI64($l6 + 104, (namespace\__loadI64($l6 + 264)));
namespace\__storeI64($l6 + 96, (namespace\__loadI64($l6 + 256)));
namespace\__copy($__bloodpdfEngineM, $l14, ($l6 + 192) & 0xFFFFFFFF, 64);
$l8 = 0;
goto B88;
B89:
$t64 = $l8;
if ($t64 === 0) { goto B233; } elseif ($t64 === 1) { goto B234; } elseif ($t64 === 2) { goto B235; } else { goto B233; }
B235:
$l8 = ($l6 + 384) & 0xFFFFFFFF;
F1550::run(($l6 + 96) & 0xFFFFFFFF, ($l6 + 256) & 0xFFFFFFFF, $l8);
F1402::run($l14, ($l6 + 192) & 0xFFFFFFFF, $l8);
goto B232;
B234:
namespace\__storeI64($l6 + 120, (namespace\__loadI64($l6 + 280)));
namespace\__storeI64($l6 + 112, (namespace\__loadI64($l6 + 272)));
namespace\__storeI64($l6 + 104, (namespace\__loadI64($l6 + 264)));
namespace\__storeI64($l6 + 96, (namespace\__loadI64($l6 + 256)));
namespace\__copy($__bloodpdfEngineM, $l14, ($l6 + 192) & 0xFFFFFFFF, 64);
goto B232;
B233:
namespace\__storeI64($l6 + 120, (namespace\__loadI64($l6 + 472)));
namespace\__storeI64($l6 + 112, (namespace\__loadI64($l6 + 464)));
namespace\__storeI64($l6 + 104, (namespace\__loadI64($l6 + 456)));
namespace\__storeI64($l6 + 96, (namespace\__loadI64($l6 + 448)));
namespace\__copy($__bloodpdfEngineM, $l14, ($l6 + 288) & 0xFFFFFFFF, 64);
B232:
$l8 = 1;
$l9 = $l1;
B88:
$l16 = 0.0;
if ((($l8 === 0))) { goto B269; }
$l16 = (namespace\__loadF64($l2 + 2800));
B269:
$l1 = ($l0 + 40) & 0xFFFFFFFF;
$l17 = (namespace\__loadF64($l6 + 120));
$l18 = (namespace\__loadF64($l6 + 104));
if (((($l11 & 1) === 0))) { goto B281; }
$l19 = (namespace\__loadF64($l6 + 112));
$l20 = (namespace\__loadF64($l6 + 96));
$l21 = 0.0;
$l22 = ($l3) ? $l16 : (0.0);
if (($l10 & 1)) { goto B280; }
$l16 = ($l9) ? $l16 : (0.0);
$l19 = $l19 + ($l22 + $l22);
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B293; }
$l21 = $l19;
if ((($l19 != (0.0)))) { goto B293; }
$l21 = 0.0;
B293:
$l19 = 0.0;
$l17 = $l17 + ($l16 + $l16);
if (((((int)(($l17 >= (0.0)))) === 0))) { goto B303; }
$l19 = $l17;
if ((($l17 != (0.0)))) { goto B303; }
$l19 = 0.0;
B303:
$l17 = $l18 - $l16;
$l18 = $l20 - $l22;
if ((($l22 > (0.0)))) { goto B315; }
if ((($l16 > (0.0)))) { goto B315; }
namespace\__copy($__bloodpdfEngineM, ($l6 + 32) & 0xFFFFFFFF, $l14, 64);
goto B314;
B315:
if ((($l22 < $l16))) { goto B323; }
if ((($l16 != $l16))) { goto B323; }
if ((($l22 == $l16))) { goto B328; }
$l22 = $l16;
goto B323;
B328:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) | (\unpack('q', \pack('e', $l22))[1]))))[1];
B323:
F1767::run(($l6 + 32) & 0xFFFFFFFF, $l14, $l22);
B314:
namespace\__storeF64($l0 + 32, $l19);
namespace\__storeF64($l0 + 24, $l21);
namespace\__storeF64($l0 + 16, $l17);
namespace\__storeF64($l0 + 8, $l18);
namespace\__storeI328($l0, 1);
namespace\__copy($__bloodpdfEngineM, $l1, ($l6 + 32) & 0xFFFFFFFF, 64);
goto B27;
B281:
$l22 = 0.0;
$l16 = ($l9) ? $l16 : (0.0);
$l18 = $l18 - $l16;
$l16 = $l17 + ($l16 + $l16);
if (((((int)(($l16 >= (0.0)))) === 0))) { goto B349; }
$l22 = $l16;
if ((($l16 != (0.0)))) { goto B349; }
$l22 = 0.0;
B349:
namespace\__storeF64($l0 + 32, $l22);
namespace\__storeI64($l0 + 24, 4686111960511545344);
namespace\__storeF64($l0 + 16, $l18);
namespace\__storeI64($l0 + 8, -4541763675970600960);
namespace\__fill($__bloodpdfEngineM, $l1, 0, 64);
namespace\__storeI64($l0 + 80, -4647714812233515008);
namespace\__storeI64($l0 + 72, -4647714812233515008);
namespace\__storeI328($l0, 1);
goto B27;
B280:
$l17 = $l20 - $l22;
$l16 = 0.0;
$l22 = $l19 + ($l22 + $l22);
if (((((int)(($l22 >= (0.0)))) === 0))) { goto B370; }
$l16 = $l22;
if ((($l22 != (0.0)))) { goto B370; }
$l16 = 0.0;
B370:
namespace\__storeI64($l0 + 32, 4686111960511545344);
namespace\__storeF64($l0 + 24, $l16);
namespace\__storeI64($l0 + 16, -4541763675970600960);
namespace\__storeF64($l0 + 8, $l17);
namespace\__fill($__bloodpdfEngineM, $l1, 0, 64);
namespace\__storeI64($l0 + 80, -4647714812233515008);
namespace\__storeI64($l0 + 72, -4647714812233515008);
namespace\__storeI328($l0, 1);
B27:
$__bloodpdfEngineG0 = ($l6 + 480) & 0xFFFFFFFF;
}
}
