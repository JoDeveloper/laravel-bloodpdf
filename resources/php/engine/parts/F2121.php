<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2121 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0.0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l12 = ($__bloodpdfEngineG0 - 14272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = (namespace\__loadI32($l0 + 4640));
$l14 = (namespace\__loadI64($l2 + 8));
$l15 = ($l14 & 0xFFFFFFFF);
$l16 = ($l13 + $l15) & 0xFFFFFFFF;
if ((($l16 < $l13))) { goto B48; }
if ((($l16 < 256))) { goto B57; }
if ((((namespace\__loadI64($l10 + 16)) === 0))) { goto B60; }
namespace\f85((namespace\__loadI6432U($l10)));
B60:
if ((($l14 === 0))) { goto B67; }
F1226::run(((((namespace\__loadI32($l2)) + ((($l15 * 704) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294966856) & 0xFFFFFFFF);
goto B41;
B67:
F1226::run($l11);
goto B41;
B57:
$l13 = 0;
$t9 = namespace\__loadI64($l0 + 2432);
$l17 = $l3;
if ((!(($l17 ^ \PHP_INT_MIN) < ($t9 ^ \PHP_INT_MIN)))) { goto B78; }
$l13 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B78:
$l16 = (F1234::run($l0, $l13, $l4, $l5));
if ((($l16 === $l13))) { goto B87; }
$l18 = (namespace\__loadI64($l0 + 2432));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B47; }
$l13 = (namespace\__loadI32($l0 + 2424));
if ((((namespace\__loadI64($l0 + 2440)) !== 0))) { goto B98; }
namespace\__store24($l12 + 11144, 0, $l18, $l13);
F569::run(($l12 + 11144) & 0xFFFFFFFF, $l18, $l18, 225951231);
$l13 = (namespace\__loadI32($l12 + 11144));
$l18 = (namespace\__loadI64($l12 + 11152));
namespace\__store24($l0 + 2424, (namespace\__loadI64($l12 + 11160)), $l18, $l13);
B98:
namespace\__storeI32((($l13 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l16);
B87:
$l19 = (namespace\__loadI64($l10 + 8));
$l16 = ($l0 + 2496) & 0xFFFFFFFF;
F872::run(($l12 + 392) & 0xFFFFFFFF, $l16, $l3);
$l18 = (namespace\__loadI64($l12 + 408));
namespace\__storeI64($l12 + 4408, $l18);
$l20 = (namespace\__loadI64($l12 + 400));
namespace\__storeI64($l12 + 4400, $l20);
namespace\__storeI32($l12 + 4396, (namespace\__loadI32($l12 + 396)));
$l21 = (namespace\__loadI32($l12 + 392));
namespace\__storeI32($l12 + 4392, $l21);
$l13 = 0;
$t28 = namespace\__loadI64($l0 + 2432);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t28 ^ \PHP_INT_MIN)))) { goto B135; }
$l13 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B135:
$t32 = namespace\__loadI64($l0 + 736);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t32 ^ \PHP_INT_MIN)))) { goto B46; }
$l13 = ((namespace\__loadI32($l0 + 728)) + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F143::run(($l12 + 11144) & 0xFFFFFFFF, $l13, $l4);
F144::run(($l12 + 8016) & 0xFFFFFFFF, $l13);
F551::run(($l12 + 4808) & 0xFFFFFFFF, $l13, $l4);
$l22 = (namespace\__loadF64($l12 + 8032));
$l23 = (namespace\__loadF64($l12 + 8016));
$l24 = (namespace\__loadF64($l12 + 11160));
$l25 = (namespace\__loadF64($l12 + 11144));
F1484::run(($l12 + 376) & 0xFFFFFFFF, $l0, $l1, $l3, $l13, ($l12 + 11144) & 0xFFFFFFFF, ($l12 + 8016) & 0xFFFFFFFF, $l4, $l5, $l7, $l8, ($l12 + 4808) & 0xFFFFFFFF);
$l26 = $l22 + ($l23 + ($l25 + $l24));
$l27 = (namespace\__loadI328U((($l13 + 3035) & 0xFFFFFFFF)));
$l28 = (namespace\__loadF64($l12 + 384));
$l8 = (namespace\__loadF64($l12 + 376));
$l29 = (namespace\__loadI328U($l9));
if ((($l29 !== 1))) { goto B168; }
$l30 = 0.0;
$l31 = (namespace\__loadF64($l9 + 8)) - $l26;
if (((((int)(($l31 >= (0.0)))) === 0))) { goto B167; }
$l30 = $l31;
if ((($l31 != (0.0)))) { goto B167; }
$l30 = 0.0;
goto B167;
B168:
$l30 = -1.0;
if (((($l27 & 255) === 14))) { goto B167; }
namespace\f552(($l12 + 360) & 0xFFFFFFFF, ($l13 + 1472) & 0xFFFFFFFF, $l5);
if ((((namespace\__loadI64($l12 + 360)) !== 1))) { goto B188; }
$t50 = namespace\__loadI328U((($l13 + 3037) & 0xFFFFFFFF));
$t51 = namespace\__loadI64($l12 + 368);
$t52 = F1191::run($t50, \unpack('e', \pack('q', $t51))[1], $l25, $l24, $l23, $l22);
$l30 = (F1124::run($l13, $t52, $l5, $l25, $l24, $l23, $l22));
goto B167;
B188:
$t54 = namespace\__loadF64($l12 + 11152);
$t55 = namespace\__loadF64($l12 + 11168);
$t56 = namespace\__loadF64($l12 + 8024);
$t57 = namespace\__loadF64($l12 + 8040);
F1485::run(($l12 + 344) & 0xFFFFFFFF, $l13, $l8, $t54, $t55, $t56, $t57);
if ((((namespace\__loadI64($l12 + 344)) === 0))) { goto B167; }
$t60 = F1546::run($l13, $l8, ($l12 + 11144) & 0xFFFFFFFF, ($l12 + 8016) & 0xFFFFFFFF);
$l30 = (F1124::run($l13, $t60, $l5, $l25, $l24, $l23, $l22));
B167:
if ((((namespace\__loadI328U($l13 + 3076)) !== 1))) { goto B212; }
$t64 = namespace\__loadF64($l13 + 2880);
$t65 = namespace\__loadF64($l13 + 2896);
$l32 = $t64 + ($l8 * (namespace\__fdiv($t65, (100.0))));
goto B211;
B212:
$l32 = (namespace\__loadF64($l13 + 2808));
B211:
$l33 = (namespace\__loadI32($l13 + 3004));
if ((($l33 > 1))) { goto B224; }
namespace\f552(($l12 + 328) & 0xFFFFFFFF, ($l13 + 2264) & 0xFFFFFFFF, $l8);
if ((((namespace\__loadI64($l12 + 328)) === 0))) { goto B43; }
B224:
namespace\f552(($l12 + 312) & 0xFFFFFFFF, ($l13 + 2264) & 0xFFFFFFFF, $l8);
$l34 = 1;
if ((((namespace\__loadI64($l12 + 312)) !== 1))) { goto B238; }
$l35 = 1;
$l31 = (namespace\__loadF64($l12 + 320));
if (((((int)(($l31 > (1.0)))) === 0))) { goto B243; }
$l34 = namespace\__sat_u64((namespace\__fdiv(($l8 + $l32), ($l32 + $l31))));
$l35 = (((1 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN))) ? $l34 : 1;
B243:
if ((($l35 === 0))) { goto B251; }
if ((($l33 > 1))) { goto B236; }
B251:
if ((($l33 > 1))) { goto B237; }
$l34 = 1;
$l36 = $l35;
$l31 = $l8;
if ((((1 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B44; }
goto B42;
B238:
$l31 = $l8;
if ((($l33 <= 1))) { goto B42; }
B237:
$l36 = $l33;
goto B44;
B236:
$l36 = $l33;
if (((($l35 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B45; }
goto B44;
B48:
namespace\f45(112975615, 1);
namespace\__trap();
B47:
namespace\f48(112975615, 48);
namespace\__trap();
B46:
namespace\f48(1231175189, 11);
namespace\__trap();
B45:
$l36 = $l35;
if (((($l35 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B43; }
B44:
$l31 = 20.0;
$l37 = namespace\__fdiv(($l8 - ($l32 * (namespace\__u64tof(((\is_int($v64 = $l36 + -1) ? $v64 : namespace\__add64($l36, -1))))))), (namespace\__u64tof($l36)));
if ((($l37 < (20.0)))) { goto B292; }
if ((($l37 != $l37))) { goto B292; }
$l31 = 20.0;
if ((($l37 == (20.0)))) { goto B292; }
$l31 = $l37;
B292:
$l34 = $l36;
goto B42;
B43:
$l34 = 1;
$l31 = $l8;
B42:
F880::run(($l12 + 296) & 0xFFFFFFFF, $l0, $l3);
$l33 = 1;
if ((((namespace\__loadI648U($l12 + 296)) !== 0))) { goto B311; }
$l33 = (int)(((namespace\__loadI32($l0 + 4664)) === $l3));
B311:
F881::run(($l12 + 280) & 0xFFFFFFFF, $l0, $l3);
$l35 = (namespace\__loadI648U($l12 + 280));
$l38 = (int)(($l18 < -6917529027641081856));
$l36 = ($l38) ? (((($l18 >> 56) & 255)) & 31) : $l20;
if ((($l36 !== 4))) { goto B325; }
$l39 = 1;
if (((($l27 & 255) === 14))) { goto B323; }
if ((((namespace\__loadI32((($l38) ? (($l12 + 4392) & 0xFFFFFFFF) : $l21))) !== 2036625250))) { goto B324; }
goto B323;
B325:
$l39 = 1;
if (((($l27 & 255) === 14))) { goto B322; }
B324:
$l39 = 0;
B323:
$l40 = 1;
if (((($l27 & 255) === 1))) { goto B321; }
B322:
$l40 = 1;
if (((F922::run($l13)) & 1)) { goto B321; }
if (((namespace\__loadI328U($l13 + 3048)))) { goto B321; }
if (((namespace\__loadI328U($l13 + 3047)))) { goto B321; }
if (((($l27 & 255) === 17))) { goto B321; }
if (((namespace\__loadI328U($l13 + 3095)) & 1)) { goto B321; }
if ((($l36 !== 8))) { goto B363; }
if ((((namespace\__loadI64(((($l18 < -6917529027641081856)) ? (($l12 + 4392) & 0xFFFFFFFF) : $l21))) !== 8387236756199926118))) { goto B363; }
$l40 = 1;
goto B321;
B363:
$l40 = 1;
if (((namespace\__loadI328U($l13 + 3087)))) { goto B321; }
if (((((namespace\__loadI328U($l13 + 3036)) & 6) === 2))) { goto B321; }
if (($l7 & 255)) { goto B321; }
$t112 = namespace\__loadI32($l0 + 4668);
$l40 = ((int)(((1 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) | (((int)((($l27 & 255) === 14))) | ((int)(($t112 === $l3))));
B321:
$l7 = 0;
$l41 = 1;
$l20 = (namespace\__loadI64($l0 + 2648));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B386; }
$l42 = (namespace\__loadI32($l0 + 2640));
$l38 = (namespace\__loadI32((((($l42 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
if ((($l38 === 4294967295))) { goto B386; }
if ((!(($l38 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B398; }
$l41 = 0;
$l7 = ($l42 + ((($l38 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI32((($l7 + 8) & 0xFFFFFFFF))) === 4294967295))) { goto B397; }
$l7 = 0;
goto B386;
B398:
namespace\f48(1231175189, 322);
namespace\__trap();
B397:
$l7 = (int)(((namespace\__loadI328U((($l7 + 26) & 0xFFFFFFFF))) === 2));
B386:
if ((($l19 !== 0))) { goto B417; }
if ((($l34 !== 1))) { goto B417; }
if (((($l7 & ((int)(($l29 === 0)))) === 0))) { goto B417; }
if (($l33 | ((int)(($l35 !== 0))))) { goto B417; }
$l42 = 0;
if ((((namespace\__loadI328U($l13 + 3055)) > 1))) { goto B416; }
if ((((namespace\__loadF64($l13 + 2840)) != (0.0)))) { goto B416; }
if ((((namespace\__loadF64($l13 + 2968)) != (0.0)))) { goto B416; }
if ((((namespace\__loadF64($l13 + 2832)) != (0.0)))) { goto B416; }
if (((namespace\__loadI328U($l13 + 3101)))) { goto B416; }
if ((((namespace\__loadI64((($l13 + 2680) & 0xFFFFFFFF))) !== 0))) { goto B416; }
if (((namespace\__loadI328U($l13 + 3097)))) { goto B416; }
if (((namespace\__loadI328U($l13 + 3104)))) { goto B416; }
if (((namespace\__loadI328U($l13 + 3105)))) { goto B416; }
if (((namespace\__loadI328U($l13 + 3106)))) { goto B416; }
if ((((namespace\__loadI328U($l13 + 3098)) === 6))) { goto B416; }
if (((($l27 & 255) !== 18))) { goto B460; }
if (((namespace\__loadI328U($l13 + 3069)))) { goto B416; }
B460:
if (((namespace\__loadI328U($l13 + 3062)))) { goto B416; }
if (((namespace\__loadI328U($l13 + 3065)))) { goto B416; }
if (((namespace\__loadI32($l13 + 3008)))) { goto B416; }
$t157 = namespace\__loadI32($l0 + 4636);
if (((($t157 >= 0x80000000 ? $t157 - 0x100000000 : $t157) > namespace\__s32(4294967295)))) { goto B416; }
F587::run(($l12 + 264) & 0xFFFFFFFF, ($l0 + 1880) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI648U($l12 + 264)) !== 0))) { goto B416; }
F587::run(($l12 + 248) & 0xFFFFFFFF, ($l0 + 2008) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI648U($l12 + 248)) !== 0))) { goto B416; }
F587::run(($l12 + 232) & 0xFFFFFFFF, ($l0 + 1752) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI648U($l12 + 232)) !== 0))) { goto B416; }
$l20 = (\is_int($v64 = $l36 + -6) ? $v64 : namespace\__add64($l36, -6));
if ((((2 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B491; }
$l27 = (($l18 < -6917529027641081856)) ? (($l12 + 4392) & 0xFFFFFFFF) : $l21;
$t166 = ($l20 & 0xFFFFFFFF);
if ($t166 === 0) { goto B496; } elseif ($t166 === 1) { goto B498; } elseif ($t166 === 2) { goto B497; } else { goto B496; }
B498:
$t167 = namespace\__loadI6432U(((((($l18 < -6917529027641081856)) ? (($l12 + 4392) & 0xFFFFFFFF) : $l21) + 3) & 0xFFFFFFFF));
$t168 = namespace\__loadI6432U($l27);
$l20 = ($t167 << (32 & 63)) | $t168;
$l42 = ((int)(($l20 !== 8317138478814225764))) & ((int)(($l20 !== 8751164148549514611)));
goto B416;
B497:
if ((((namespace\__loadI64($l27)) !== 8387236756199926118))) { goto B491; }
goto B416;
B496:
$t171 = namespace\__loadI6432U(((((($l18 < -6917529027641081856)) ? (($l12 + 4392) & 0xFFFFFFFF) : $l21) + 2) & 0xFFFFFFFF));
$t172 = namespace\__loadI6432U($l27);
if ((((($t171 << (32 & 63)) | $t172) === 7957707110105773410))) { goto B416; }
B491:
$l42 = 1;
goto B416;
B417:
$l38 = 1;
$l42 = 0;
if (($l29)) { goto B415; }
B416:
namespace\f552(($l12 + 216) & 0xFFFFFFFF, ($l13 + 1472) & 0xFFFFFFFF, $l5);
$l38 = (int)(((namespace\__loadI64($l12 + 216)) !== 0));
B415:
$l27 = 1;
if (($l40)) { goto B531; }
if ((($l36 !== 4))) { goto B534; }
if ((((namespace\__loadI32(((($l18 < -6917529027641081856)) ? (($l12 + 4392) & 0xFFFFFFFF) : $l21))) === 1819112552))) { goto B531; }
B534:
$l27 = 0;
B531:
$l40 = (int)(($l24 > (0.0)));
$l29 = $l27 | ((int)(($l22 > (0.0))));
$l43 = (int)(($l25 > (0.0)));
$l44 = $l27 | ((int)(($l23 > (0.0))));
$l22 = (namespace\__loadF64($l12 + 11168));
$l24 = (namespace\__loadF64($l12 + 8040));
$l45 = (F155::run($l13));
$l7 = 0;
if ((($l36 !== 2))) { goto B554; }
$t184 = namespace\__loadI3216U(((($l18 < -6917529027641081856)) ? (($l12 + 4392) & 0xFFFFFFFF) : $l21));
$l7 = $l41 & ((int)(($t184 === 29288)));
B554:
$l21 = $l40 | $l29;
$l40 = $l43 | $l44;
$l13 = (namespace\__loadI328U($l13 + 3055));
if ((($l18 < 1))) { goto B564; }
namespace\f64(($l12 + 4392) & 0xFFFFFFFF);
B564:
namespace\__storeI64($l12 + 3984, (namespace\__loadI64($l12 + 11168)));
namespace\__storeI64($l12 + 3976, (namespace\__loadI64($l12 + 11160)));
namespace\__storeI64($l12 + 3968, (namespace\__loadI64($l12 + 11152)));
namespace\__storeI64($l12 + 3960, (namespace\__loadI64($l12 + 11144)));
namespace\__storeI64($l12 + 3992, (namespace\__loadI64($l12 + 8016)));
namespace\__storeI64($l12 + 4000, (namespace\__loadI64($l12 + 8024)));
namespace\__storeI64($l12 + 4008, (namespace\__loadI64($l12 + 8032)));
namespace\__storeI64($l12 + 4016, (namespace\__loadI64($l12 + 8040)));
namespace\__storeI64($l12 + 4024, (namespace\__loadI64($l12 + 4808)));
namespace\__storeI64($l12 + 4032, (namespace\__loadI64($l12 + 4816)));
namespace\__storeI64($l12 + 4040, (namespace\__loadI64($l12 + 4824)));
namespace\__storeI64($l12 + 4048, (namespace\__loadI64($l12 + 4832)));
namespace\__storeF64($l12 + 4112, $l30);
namespace\__storeF64($l12 + 4104, $l26);
$l23 = $l23 + $l25;
namespace\__storeF64($l12 + 4096, $l23);
$l25 = $l24 + $l22;
namespace\__storeF64($l12 + 4088, $l25);
namespace\__storeF64($l12 + 4080, $l28);
namespace\__storeI328($l12 + 4152, $l38);
namespace\__storeI328($l12 + 4162, (int)(($l35 !== 0)));
namespace\__storeI328($l12 + 4160, $l42);
namespace\__storeI328($l12 + 4159, $l7);
namespace\__storeI328($l12 + 4158, $l39);
namespace\__storeI328($l12 + 4156, $l21 & 1);
namespace\__storeI328($l12 + 4155, $l40 & 1);
namespace\__storeI328($l12 + 4154, $l27);
namespace\__storeI328($l12 + 4153, $l45 & 1);
namespace\__storeF64($l12 + 4144, $l32);
namespace\__storeI328($l12 + 4161, $l33);
namespace\__storeI64($l12 + 4064, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l12 + 4056, (namespace\__loadI64($l9)));
namespace\__storeI328($l12 + 4157, (int)((($l13 & 255) === 0)));
namespace\__storeI64($l12 + 4128, $l34);
namespace\__storeF64($l12 + 4136, $l31);
namespace\__storeF64($l12 + 4072, $l8);
$l31 = (((1 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN))) ? $l31 : $l8;
namespace\__storeF64($l12 + 4120, $l31);
F938::run(($l12 + 192) & 0xFFFFFFFF, $l16, $l3, $l6);
$l18 = (namespace\__loadI64($l12 + 208));
namespace\__storeI64($l12 + 3952, $l18);
namespace\__storeI64($l12 + 3944, (namespace\__loadI64($l12 + 200)));
namespace\__storeI64($l12 + 3936, (namespace\__loadI64($l12 + 192)));
if ((($l7 === 0))) { goto B629; }
if ((((namespace\__loadI64($l10 + 16)) === 0))) { goto B632; }
namespace\f85((namespace\__loadI6432U($l10)));
B632:
if ((($l14 === 0))) { goto B639; }
$t209 = namespace\__loadI32($l2);
F2132::run($l0, $l3, ($l12 + 3960) & 0xFFFFFFFF, $l5, ($l12 + 3936) & 0xFFFFFFFF, ((($t209 + ((($l15 * 704) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294966856) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B41; }
namespace\f64(($l12 + 3936) & 0xFFFFFFFF);
goto B41;
B639:
F2132::run($l0, $l3, ($l12 + 3960) & 0xFFFFFFFF, $l5, ($l12 + 3936) & 0xFFFFFFFF, $l11);
if ((($l18 < 1))) { goto B41; }
namespace\f64(($l12 + 3936) & 0xFFFFFFFF);
goto B41;
B629:
$l7 = 0;
$t212 = namespace\__loadI64($l0 + 2432);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t212 ^ \PHP_INT_MIN)))) { goto B656; }
$l7 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B656:
$l35 = (namespace\__loadI64($l0 + 736));
$l36 = $l7;
$l39 = 4294967295;
$l21 = (int)(($l14 === 0));
if ((($l21 === 0))) { goto B674; }
$l29 = 4294967295;
goto B673;
B674:
if ((!(($l36 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B672; }
$l29 = 4294967295;
$l13 = ((namespace\__loadI32($l0 + 728)) + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l13 + 3087) & 0xFFFFFFFF))))) { goto B673; }
$l29 = 4294967295;
$l39 = 4294967295;
$l13 = ($l13 + 3036) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l13)) & 6) === 2))) { goto B691; }
$l39 = 4294967295;
$l9 = ((namespace\__loadI32($l2)) + ((($l15 * 704) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l9 + 4294967291) & 0xFFFFFFFF))))) { goto B691; }
$t227 = namespace\__loadI32((($l9 + 4294967232) & 0xFFFFFFFF));
F587::run(($l12 + 176) & 0xFFFFFFFF, ($l0 + 1880) & 0xFFFFFFFF, $t227);
$l14 = (namespace\__loadI64($l12 + 176));
if (((($l14 & 255) !== 1))) { goto B704; }
$l39 = (((($l14 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B691;
B704:
$l39 = (namespace\__loadI32((($l9 + 4294967260) & 0xFFFFFFFF)));
B691:
if (((((namespace\__loadI328U($l13)) & 6) === 2))) { goto B673; }
$l13 = ((namespace\__loadI32($l2)) + ((($l15 * 704) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l13 + 4294967290) & 0xFFFFFFFF))))) { goto B673; }
$t236 = namespace\__loadI32((($l13 + 4294967232) & 0xFFFFFFFF));
F587::run(($l12 + 160) & 0xFFFFFFFF, ($l0 + 2008) & 0xFFFFFFFF, $t236);
$l14 = (namespace\__loadI64($l12 + 160));
if (((($l14 & 255) !== 1))) { goto B725; }
$l29 = (((($l14 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B673;
B725:
$l29 = (namespace\__loadI32((($l13 + 4294967264) & 0xFFFFFFFF)));
B673:
if ((!(($l36 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B671; }
$t241 = namespace\__loadI32($l0 + 728);
$l13 = (($l7 * 3128) & 0xFFFFFFFF);
$l9 = ($t241 + $l13) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l9 + 3108) & 0xFFFFFFFF))))) { goto B739; }
$l38 = 0;
goto B738;
B739:
namespace\__copy($__bloodpdfEngineM, ($l12 + 808) & 0xFFFFFFFF, $l9, 3128);
F136::run(($l12 + 808) & 0xFFFFFFFF);
$l38 = (F1491::run($l0, $l3, ($l12 + 808) & 0xFFFFFFFF, $l8, $l38, ($l38) ? $l30 : (0.0)));
namespace\f854(($l12 + 808) & 0xFFFFFFFF);
$t245 = namespace\__loadI64($l0 + 736);
if ((!(($l36 ^ \PHP_INT_MIN) < ($t245 ^ \PHP_INT_MIN)))) { goto B670; }
B738:
$t247 = namespace\__loadI32($l0 + 728);
$l44 = (F1357::run($l0, ($t247 + $l13) & 0xFFFFFFFF, $l3));
$t249 = namespace\__loadI64($l0 + 736);
if ((!(($l36 ^ \PHP_INT_MIN) < ($t249 ^ \PHP_INT_MIN)))) { goto B669; }
$l45 = (namespace\__loadI32($l0 + 4636));
$l43 = 0;
$l13 = ((namespace\__loadI32($l0 + 728)) + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = (namespace\__loadI32($l13 + 3008));
if ((($l9 === 0))) { goto B767; }
if (((namespace\__loadI328U($l13 + 3112)))) { goto B774; }
if ((((namespace\__loadI328U($l13 + 3113)) !== 1))) { goto B767; }
if ((((namespace\__loadI328U($l13 + 3114)) !== 1))) { goto B767; }
B774:
namespace\__storeI32($l0 + 4636, $l9);
$l43 = 1;
B767:
$l6 = 1;
if (((($l42 & ($l38 ^ 1)) !== 1))) { goto B668; }
if ((($l39 !== 4294967295))) { goto B668; }
if ((($l29 !== 4294967295))) { goto B668; }
if (($l21)) { goto B796; }
$t265 = namespace\__loadI32($l2);
if (((F2133::run($l0, $l1, $l3, ($l12 + 3960) & 0xFFFFFFFF, $l5, ($l12 + 3936) & 0xFFFFFFFF, ((($t265 + ((($l15 * 704) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294966856) & 0xFFFFFFFF)) & 1)) { goto B795; }
goto B668;
B796:
if (((((F2133::run($l0, $l1, $l3, ($l12 + 3960) & 0xFFFFFFFF, $l5, ($l12 + 3936) & 0xFFFFFFFF, $l11)) & 1) === 0))) { goto B668; }
B795:
if ((($l18 < 1))) { goto B809; }
namespace\f64(($l12 + 3936) & 0xFFFFFFFF);
B809:
if ((((namespace\__loadI64($l10 + 16)) === 0))) { goto B814; }
namespace\f85((namespace\__loadI6432U($l10)));
B814:
F1359::run($l0, $l44);
F1529::run($l0, 0);
goto B41;
B672:
namespace\f48(112975615, 124);
namespace\__trap();
B671:
namespace\f48(112975615, 248);
namespace\__trap();
B670:
namespace\f48(112975615, 286);
namespace\__trap();
B669:
namespace\f48(112975615, 300);
namespace\__trap();
B668:
namespace\__zero24($l12 + 784);
namespace\__storeI64($l12 + 760, 0);
namespace\__storeI64($l12 + 768, 0);
namespace\__storeI64($l12 + 776, 0);
namespace\__storeF64($l12 + 728, $l23);
namespace\__storeI64($l12 + 736, (namespace\__loadI64($l10)));
namespace\__storeI64($l12 + 744, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l12 + 752, (namespace\__loadI64($l10 + 16)));
$l14 = (namespace\__loadI64($l0 + 4208));
$l35 = (namespace\__loadI64($l0 + 4232));
$l42 = 21;
if (((F528::run($l16, $l3, 1229512)) & 1)) { goto B856; }
$l41 = 1;
goto B855;
B856:
$l9 = (F982::run($l16, $l3, 1229392)) & 1;
$l18 = (F2030::run($l16, $l3, 1229464));
if (((($l18 & 255) !== 1))) { goto B866; }
$l6 = (((($l18 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B865;
B866:
$l6 = 1;
if ((($l9 === 0))) { goto B865; }
$l13 = 4294967295;
$l18 = (namespace\__loadI64($l0 + 2648));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B878; }
$l13 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 2640)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B878:
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 4294967295))) { goto B865; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B893; }
$l10 = ((namespace\__loadI32($l0 + 2640)) + ((($l13 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l10 + 26) & 0xFFFFFFFF))) !== 1))) { goto B896; }
if (((((F528::run($l16, $l13, 1248488)) & 1) === 0))) { goto B896; }
$l13 = ($l6 + 1) & 0xFFFFFFFF;
if (((($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) < ($l6 >= 0x80000000 ? $l6 - 0x100000000 : $l6)))) { goto B888; }
$l6 = $l13;
B896:
$l13 = (namespace\__loadI32((($l10 + 8) & 0xFFFFFFFF)));
continue 1;
B893:
break;
}
namespace\f48(112975615, 463);
namespace\__trap();
B888:
namespace\f45(112975615, 477);
namespace\__trap();
B865:
$l41 = ($l9) ? 4294967295 : 1;
F720::run(($l12 + 672) & 0xFFFFFFFF, $l16, $l3, 1246832);
if ((((namespace\__loadI328U($l12 + 672)) === 0))) { goto B855; }
namespace\__storeI64($l12 + 720, (namespace\__loadI64($l12 + 696)));
namespace\__storeI64($l12 + 712, (namespace\__loadI64($l12 + 688)));
namespace\__storeI64($l12 + 704, (namespace\__loadI64($l12 + 680)));
namespace\f65(($l12 + 136) & 0xFFFFFFFF, ($l12 + 704) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l12 + 152));
$l20 = (namespace\__loadI64($l12 + 144));
$l10 = (namespace\__loadI32($l12 + 140));
$l13 = (namespace\__loadI32($l12 + 136));
if ((((namespace\__loadI64($l12 + 720)) < 1))) { goto B942; }
namespace\f64(($l12 + 704) & 0xFFFFFFFF);
B942:
namespace\__storeI32($l12 + 652, $l10);
namespace\__storeI32($l12 + 648, $l13);
namespace\__storeI64($l12 + 664, $l18);
namespace\__storeI64($l12 + 656, $l20);
$l10 = (int)(($l18 < -6917529027641081856));
if ((((($l10) ? (((($l18 >> 56) & 255)) & 31) : $l20) !== 1))) { goto B957; }
$l13 = (namespace\__loadI328U((($l10) ? (($l12 + 648) & 0xFFFFFFFF) : $l13)));
if ((($l18 < 1))) { goto B963; }
namespace\f64(($l12 + 648) & 0xFFFFFFFF);
B963:
$l42 = 6;
$l13 = ($l13 + 4294967247) & 0xFFFFFFFF;
$t312 = ((($l13 << (5 & 31)) & 0xFFFFFFFF) | (($l13 & 248) >> (3 & 31))) & 255;
if ($t312 === 0) { goto B952; } elseif ($t312 === 1) { goto B956; } elseif ($t312 === 2) { goto B955; } elseif ($t312 === 3) { goto B953; } elseif ($t312 === 4) { goto B956; } elseif ($t312 === 5) { goto B956; } elseif ($t312 === 6) { goto B855; } elseif ($t312 === 7) { goto B954; } else { goto B956; }
B957:
if ((($l18 < 1))) { goto B855; }
namespace\f64(($l12 + 648) & 0xFFFFFFFF);
B956:
$l42 = 21;
goto B855;
B955:
$l42 = 7;
goto B855;
B954:
$l42 = 8;
goto B855;
B953:
$l42 = 9;
goto B855;
B952:
$l42 = 4;
B855:
$l11 = 0;
$l13 = (F528::run($l16, $l3, 1229344)) & 1;
if ((($l13 === 0))) { goto B992; }
$l11 = (F982::run($l16, $l3, 1229488)) ^ 1;
B992:
$l46 = (F528::run($l16, $l3, 1239320));
if ((($l13 === 0))) { goto B1003; }
$l13 = 4294967295;
$l18 = (namespace\__loadI64($l0 + 2648));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B1007; }
$l13 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 2640)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B1007:
$l9 = 4294967295;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 4294967295))) { goto B1020; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B1018; }
$l10 = ((namespace\__loadI32($l0 + 2640)) + ((($l13 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l10 + 26) & 0xFFFFFFFF))) !== 1))) { goto B1027; }
$l9 = (($l9 === 4294967295)) ? $l13 : $l9;
if (((F528::run($l16, $l13, 1229368)) & 1)) { goto B1019; }
B1027:
$l13 = (namespace\__loadI32((($l10 + 8) & 0xFFFFFFFF)));
continue 1;
}
B1020:
F2134::run($l0, ($l12 + 760) & 0xFFFFFFFF, $l1, $l7, $l11 ^ 1, ($l12 + 3936) & 0xFFFFFFFF);
$t331 = namespace\__loadI64($l0 + 736);
if ((!(($l36 ^ \PHP_INT_MIN) < ($t331 ^ \PHP_INT_MIN)))) { goto B1017; }
$l13 = ((namespace\__loadI32($l0 + 728)) + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1188::run(($l12 + 616) & 0xFFFFFFFF, $l1, $l13);
namespace\__storeI328($l12 + 615, 0);
F1189::run(($l12 + 760) & 0xFFFFFFFF, $l1, 1229416, $l13, $l7, 0, ($l12 + 3936) & 0xFFFFFFFF, 0, 1, ($l12 + 616) & 0xFFFFFFFF, ($l12 + 615) & 0xFFFFFFFF);
goto B1003;
B1019:
if ((($l11 | ((int)(($l13 === $l9)))) & 1)) { goto B1003; }
namespace\__zero24($l12 + 584);
F742::run($l0, $l1, $l13, $l31, $l30, ($l12 + 3936) & 0xFFFFFFFF, 0, 0.0, ($l12 + 584) & 0xFFFFFFFF);
$l20 = (namespace\__loadI64($l12 + 600));
$l47 = (namespace\__loadI64($l12 + 592));
$l18 = $l47;
$l9 = (namespace\__loadI32($l12 + 584));
$l10 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === 0))) { goto B1068; }
namespace\__copy($__bloodpdfEngineM, ($l12 + 480) & 0xFFFFFFFF, $l10, 104);
$t339 = namespace\__loadF64($l12 + 480);
$t340 = namespace\__loadF64($l12 + 488);
F113::run($l0, ($l12 + 480) & 0xFFFFFFFF, $l25 - $t339, $l23 - $t340);
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1));
$l10 = ($l10 + 104) & 0xFFFFFFFF;
$t341 = namespace\__loadF64($l12 + 504);
$l23 = $l23 + $t341;
namespace\f114(($l12 + 784) & 0xFFFFFFFF, ($l12 + 480) & 0xFFFFFFFF);
continue 1;
}
B1068:
$l18 = (namespace\__loadI64(0 + 1299160));
$l48 = $l18 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l48 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l48 + 1) ? $v64 : namespace\__add64($l48, 1)))) | ($l18 & -4294967296));
namespace\__storeF64($l12 + 728, $l23);
namespace\f154($l9, ($l9) ? ((($l20 === 0)) ? $l47 : 0) : $l47, $l20);
namespace\__storeI6432(0 + 1299160, $l18);
goto B1002;
B1018:
namespace\f48(112975615, 574);
namespace\__trap();
B1017:
namespace\f48(112975615, 627);
namespace\__trap();
B1003:
$l13 = 4294967295;
B1002:
if (((((F528::run($l16, $l3, 1229368)) & 1) === 0))) { goto B1102; }
F527::run(($l12 + 120) & 0xFFFFFFFF, $l16, $l3);
$l18 = (namespace\__loadI64($l12 + 120));
if (((($l18 & 255) !== 1))) { goto B1102; }
$l9 = 0;
$l10 = (((($l18 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (((((F528::run($l16, $l10, 1229344)) & 1) === 0))) { goto B1112; }
$l9 = (F982::run($l16, $l10, 1229488));
B1112:
if (((((F528::run($l16, $l10, 1229344)) & 1) === 0))) { goto B1102; }
F2134::run($l0, ($l12 + 760) & 0xFFFFFFFF, $l1, $l7, $l9, ($l12 + 3936) & 0xFFFFFFFF);
B1102:
$t352 = namespace\__loadI64($l0 + 736);
if ((!(($l36 ^ \PHP_INT_MIN) < ($t352 ^ \PHP_INT_MIN)))) { goto B1128; }
$l10 = ((namespace\__loadI32($l0 + 728)) + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l10 + 3035) & 0xFFFFFFFF))) !== 18))) { goto B1125; }
if ((((namespace\__loadI328U((($l10 + 3069) & 0xFFFFFFFF))) !== 1))) { goto B1125; }
if (($l21)) { goto B1127; }
$l10 = ((namespace\__loadI32($l2)) + ((($l15 * 704) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l18 = (F2030::run($l16, $l3, 1239632));
if (((($l18 & 255) !== 1))) { goto B1145; }
$l49 = (((($l18 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B1144;
B1145:
$l49 = (namespace\__loadI32((($l10 + 4294967244) & 0xFFFFFFFF)));
B1144:
$l9 = (namespace\__loadI328U((($l10 + 4294967279) & 0xFFFFFFFF)));
goto B1126;
B1128:
namespace\f48(112975615, 759);
namespace\__trap();
B1127:
$l18 = (F2030::run($l16, $l3, 1239632));
$l49 = ((($l18 & 255) === 0)) ? 1 : ((((($l18 >> 32) & 4294967295)) & 0xFFFFFFFF));
$l9 = 21;
B1126:
$l10 = 0;
$t366 = namespace\__loadI64($l0 + 2432);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t366 ^ \PHP_INT_MIN)))) { goto B1169; }
$l10 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1169:
$l18 = (namespace\__loadI64($l0 + 736));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B1185; }
$l7 = (namespace\__loadI32($l0 + 728));
namespace\__copy($__bloodpdfEngineM, ($l12 + 8016) & 0xFFFFFFFF, ($l7 + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F136::run(($l12 + 8016) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l12 + 11144) & 0xFFFFFFFF, ($l12 + 8016) & 0xFFFFFFFF, 3128);
$l16 = (namespace\__loadI328U($l12 + 14212));
F587::run(($l12 + 104) & 0xFFFFFFFF, ($l0 + 1752) & 0xFFFFFFFF, $l3);
$l36 = (namespace\__loadI64($l12 + 104));
$l10 = ((($l36 & 255) === 0)) ? $l10 : ((((($l36 >> 32) & 4294967295)) & 0xFFFFFFFF));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B1184; }
$l16 = ((($l9 & 255) !== 21)) ? ((($l16 === 4)) ? $l9 : $l16) : $l16;
namespace\__copy($__bloodpdfEngineM, ($l12 + 8016) & 0xFFFFFFFF, ($l7 + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F136::run(($l12 + 8016) & 0xFFFFFFFF);
$l9 = (namespace\__loadI328U($l12 + 11102));
if (($l9)) { goto B1206; }
if (($l16 & 255)) { goto B1206; }
namespace\f854(($l12 + 8016) & 0xFFFFFFFF);
namespace\f854(($l12 + 11144) & 0xFFFFFFFF);
goto B1125;
B1206:
$l50 = (namespace\__loadI328U($l12 + 14248));
$t380 = namespace\__loadI32($l12 + 9968);
$t381 = namespace\__loadI64($l12 + 9976);
$t382 = namespace\__loadI3216U($l12 + 11028);
$t383 = namespace\__loadI328U($l12 + 11065);
$l10 = (F1176::run($l1, $t380, $t381, $t382, $t383, 100.0));
$l7 = (namespace\__loadI32($l12 + 11044));
$l23 = (namespace\__loadF64($l12 + 10824));
$l24 = (F117::run($l1, $l10, $l23));
$l32 = (F118::run($l1, $l10, $l23));
$l22 = (F1177::run($l1, $l10, ($l12 + 8016) & 0xFFFFFFFF));
F1188::run(($l12 + 7984) & 0xFFFFFFFF, $l1, ($l12 + 11144) & 0xFFFFFFFF);
if (($l9)) { goto B1238; }
$l9 = ($l0 + 472) & 0xFFFFFFFF;
$l18 = (namespace\__loadI64($l12 + 13160));
$t392 = namespace\__loadI64($l12 + 13152);
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t392) === 0))) { goto B1242; }
$l51 = $l50 & 255;
F1386::run(($l12 + 7936) & 0xFFFFFFFF, $l0, $l1, ($l12 + 13144) & 0xFFFFFFFF, $l23, $l7, (int)(($l51 !== 0)), 0.0, 0.0, 1);
if ((((namespace\__loadI328U($l12 + 7936)) === 0))) { goto B1242; }
$l23 = (namespace\__loadF64($l12 + 7976));
$l24 = (namespace\__loadF64($l12 + 7968));
namespace\f854(($l12 + 11144) & 0xFFFFFFFF);
F831::run(($l12 + 4808) & 0xFFFFFFFF);
namespace\__storeI328($l12 + 7843, 3);
$l16 = (F140::run($l9, ($l12 + 4808) & 0xFFFFFFFF));
namespace\__storeF64($l12 + 4416, ($l51) ? (5.25) : (0.0));
namespace\__storeI64($l12 + 4408, 0);
namespace\__storeF64($l12 + 4400, ($l51) ? (0.0) : (5.25));
namespace\__storeI64($l12 + 4392, 0);
namespace\__fill($__bloodpdfEngineM, ((($l12 + 4392) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF, 0, 64);
$l9 = (F145::run(($l0 + 3024) & 0xFFFFFFFF, ($l12 + 4392) & 0xFFFFFFFF));
namespace\__storeI64($l12 + 4368, 0);
namespace\__storeI64($l12 + 4360, 0);
namespace\__storeF64($l12 + 4384, $l23);
namespace\__storeF64($l12 + 4376, $l24);
namespace\__storeI64($l12 + 4576, 0);
namespace\__storeI64($l12 + 4584, 0);
namespace\__storeI64($l12 + 4592, 0);
F146::run(($l12 + 4704) & 0xFFFFFFFF, 13, ($l12 + 4360) & 0xFFFFFFFF, $l16, $l9, 0, 0, ($l12 + 4576) & 0xFFFFFFFF);
$l18 = (F148::run(($l12 + 4704) & 0xFFFFFFFF, ($l0 + 4104) & 0xFFFFFFFF));
$l36 = (namespace\__loadI64($l0 + 4112));
if ((!(($l18 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B1183; }
$l16 = ($l12 + 7944) & 0xFFFFFFFF;
$l9 = (namespace\__loadI32($l0 + 4104));
if ((((namespace\__loadI64($l0 + 4120)) !== 0))) { goto B1286; }
namespace\__store24($l12 + 4288, 0, $l36, $l9);
namespace\f149(($l12 + 4288) & 0xFFFFFFFF, $l36, $l36, 2988330775);
$l9 = (namespace\__loadI32($l12 + 4288));
$l36 = (namespace\__loadI64($l12 + 4296));
namespace\__store24($l0 + 4104, (namespace\__loadI64($l12 + 4304)), $l36, $l9);
B1286:
$l9 = ($l9 + (namespace\__mul32((($l18 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l7 = ($l9 + 240) & 0xFFFFFFFF;
$t409 = namespace\__loadI32($l7);
$l49 = ($l9 + 248) & 0xFFFFFFFF;
$t410 = namespace\__loadI64($l49);
$l9 = ($l9 + 256) & 0xFFFFFFFF;
$t411 = namespace\__loadI64($l9);
F330::run($t409, $t410, $t411);
namespace\__storeI64($l9, (namespace\__loadI64($l16 + 16)));
namespace\__storeI64($l49, (namespace\__loadI64($l16 + 8)));
namespace\__storeI64($l7, (namespace\__loadI64($l16)));
namespace\__storeI32($l12 + 4340, (namespace\__loadI32($l12 + 11044)));
namespace\__storeI64($l12 + 4288, (namespace\__loadI64($l12 + 10568)));
namespace\__storeI64($l12 + 4296, (namespace\__loadI64($l12 + 10576)));
namespace\__storeI64($l12 + 4304, (namespace\__loadI64($l12 + 10584)));
$l16 = (namespace\__loadI328U($l12 + 11078));
$l9 = (namespace\__loadI328U($l12 + 11082));
$l32 = (namespace\__loadF64($l12 + 10824));
$l26 = (namespace\__loadF64($l12 + 10840));
$l28 = (namespace\__loadF64($l12 + 10848));
$l7 = (namespace\__loadI3216U($l12 + 11118));
$l49 = (namespace\__loadI328U($l12 + 11057));
$l50 = (namespace\__loadI328U($l12 + 11071));
namespace\__storeI328($l12 + 4348, (namespace\__loadI328U($l12 + 11074)));
namespace\__storeI328($l12 + 4347, $l50);
namespace\__storeI328($l12 + 4344, $l49);
namespace\__storeI32($l12 + 4336, 0);
namespace\__storeI3216($l12 + 4345, $l7);
namespace\__storeF64($l12 + 4328, $l28);
namespace\__storeF64($l12 + 4320, $l26);
namespace\__storeF64($l12 + 4312, $l32);
namespace\__storeI328($l12 + 4350, 0);
namespace\__storeI328($l12 + 4352, $l16 | (($l9 << (1 & 31)) & 0xFFFFFFFF));
namespace\__storeI328($l12 + 4351, (namespace\__loadI328U($l12 + 11070)));
namespace\__storeI328($l12 + 4349, (namespace\__loadI328U($l12 + 11081)));
namespace\f854(($l12 + 8016) & 0xFFFFFFFF);
F1371::run(($l12 + 760) & 0xFFFFFFFF, ($l12 + 4704) & 0xFFFFFFFF, $l23, ($l12 + 4288) & 0xFFFFFFFF, $l10, $l24 + (5.25), $l23, $l22, ($l12 + 7984) & 0xFFFFFFFF, ($l12 + 3936) & 0xFFFFFFFF);
goto B1125;
B1242:
$l51 = $l16 & 255;
if ((((($l51 + 4294967295) & 0xFFFFFFFF) < 3))) { goto B1362; }
if ((($l51 !== 20))) { goto B1237; }
$l18 = (namespace\__loadI64($l12 + 13136));
namespace\__storeI64($l12 + 4528, $l18);
namespace\__storeI64($l12 + 4520, (namespace\__loadI64($l12 + 13128)));
namespace\__storeI64($l12 + 4512, (namespace\__loadI64($l12 + 13120)));
if ((($l18 > 0))) { goto B1376; }
if ((($l18 !== -5764607523034234880))) { goto B1375; }
B1376:
namespace\f73(($l12 + 4512) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l12 + 4528));
B1375:
namespace\f854(($l12 + 11144) & 0xFFFFFFFF);
$l36 = (namespace\__loadI64($l12 + 4520));
goto B1236;
B1362:
$l49 = ((($l12 + 4192) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l26 = 1.0;
namespace\f854(($l12 + 11144) & 0xFFFFFFFF);
$l28 = \floor((($l24 * (1.3333333333333333)) + (0.5)));
$l24 = \floor(((namespace\__fdiv($l28, (3.0))) + (0.5)));
if ((($l24 < (1.0)))) { goto B1394; }
if ((($l24 != $l24))) { goto B1394; }
$l26 = $l24;
if ((($l24 != (1.0)))) { goto B1394; }
$l26 = 1.0;
B1394:
F831::run(($l12 + 4808) & 0xFFFFFFFF);
namespace\__storeI32($l12 + 7836, $l7);
namespace\__storeI328($l12 + 7843, 3);
namespace\__storeF64($l12 + 7616, $l23);
$l9 = (F140::run($l9, ($l12 + 4808) & 0xFFFFFFFF));
namespace\__storeI64($l12 + 4208, 0);
namespace\__storeI64($l12 + 4192, 0);
$l32 = $l23 + (0.75);
$l50 = $l50 & 255;
namespace\__storeF64($l12 + 4216, ($l50) ? $l32 : (0.0));
namespace\__storeF64($l12 + 4200, ($l50) ? (0.0) : $l32);
namespace\__fill($__bloodpdfEngineM, $l49, 0, 64);
$l49 = (F145::run(($l0 + 3024) & 0xFFFFFFFF, ($l12 + 4192) & 0xFFFFFFFF));
namespace\__storeI64($l12 + 4368, 0);
namespace\__storeI64($l12 + 4360, 0);
$l23 = $l26 * (0.75);
namespace\__storeF64($l12 + 4384, $l23);
namespace\__storeF64($l12 + 4376, $l23);
namespace\__storeI64($l12 + 4576, 0);
namespace\__storeI64($l12 + 4584, 0);
namespace\__storeI64($l12 + 4592, 0);
F146::run(($l12 + 4600) & 0xFFFFFFFF, 13, ($l12 + 4360) & 0xFFFFFFFF, $l9, $l49, 0, 0, ($l12 + 4576) & 0xFFFFFFFF);
$l18 = (F148::run(($l12 + 4600) & 0xFFFFFFFF, ($l0 + 4104) & 0xFFFFFFFF));
$l36 = (namespace\__loadI64($l0 + 4112));
if ((!(($l18 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B1182; }
$l24 = $l23 * (0.5);
$l9 = (namespace\__loadI32($l0 + 4104));
$l49 = ($l18 & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 4120)) !== 0))) { goto B1440; }
namespace\__store24($l12 + 4288, 0, $l36, $l9);
namespace\f149(($l12 + 4288) & 0xFFFFFFFF, $l36, $l36, 2988330775);
$l9 = (namespace\__loadI32($l12 + 4288));
$l18 = (namespace\__loadI64($l12 + 4296));
namespace\__store24($l0 + 4104, (namespace\__loadI64($l12 + 4304)), $l18, $l9);
B1440:
F1399::run(((($l9 + ((($l49 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF, $l16, $l24, $l24, $l24, $l23, $l7);
namespace\__storeI32($l12 + 4340, (namespace\__loadI32($l12 + 11044)));
namespace\__storeI64($l12 + 4288, (namespace\__loadI64($l12 + 10568)));
namespace\__storeI64($l12 + 4296, (namespace\__loadI64($l12 + 10576)));
namespace\__storeI64($l12 + 4304, (namespace\__loadI64($l12 + 10584)));
$l16 = (namespace\__loadI328U($l12 + 11078));
$l9 = (namespace\__loadI328U($l12 + 11082));
$l7 = (namespace\__loadI328U($l12 + 11081));
$l49 = (namespace\__loadI328U($l12 + 11070));
$l24 = (namespace\__loadF64($l12 + 10824));
$l26 = (namespace\__loadF64($l12 + 10840));
$l37 = (namespace\__loadF64($l12 + 10848));
$l50 = (namespace\__loadI328U($l12 + 11057));
$l51 = (namespace\__loadI3216U($l12 + 11118));
$l52 = (namespace\__loadI328U($l12 + 11071));
namespace\__storeI328($l12 + 4348, (namespace\__loadI328U($l12 + 11074)));
namespace\__storeI328($l12 + 4347, $l52);
namespace\__storeI3216($l12 + 4345, $l51);
namespace\__storeI328($l12 + 4344, $l50);
namespace\__storeI32($l12 + 4336, 0);
namespace\__storeF64($l12 + 4328, $l37);
namespace\__storeF64($l12 + 4320, $l26);
namespace\__storeF64($l12 + 4312, $l24);
namespace\__storeI328($l12 + 4351, $l49);
namespace\__storeI328($l12 + 4350, 0);
namespace\__storeI328($l12 + 4349, $l7);
namespace\__storeI328($l12 + 4352, $l16 | (($l9 << (1 & 31)) & 0xFFFFFFFF));
namespace\f854(($l12 + 8016) & 0xFFFFFFFF);
F1371::run(($l12 + 760) & 0xFFFFFFFF, ($l12 + 4600) & 0xFFFFFFFF, (\floor((($l28 * (0.45)) + (0.5)))) * (0.75), ($l12 + 4288) & 0xFFFFFFFF, $l10, $l32 + $l23, $l23, $l22, ($l12 + 7984) & 0xFFFFFFFF, ($l12 + 3936) & 0xFFFFFFFF);
goto B1125;
B1238:
namespace\f854(($l12 + 11144) & 0xFFFFFFFF);
$l16 = ((namespace\__loadI32($l0 + 4628)) + 1) & 0xFFFFFFFF;
if ((($l16 === 0))) { goto B1181; }
$l20 = (namespace\__loadI64($l0 + 4304));
namespace\__storeI32($l12 + 4836, $l16);
namespace\__storeI32($l12 + 4832, $l49);
namespace\__store24($l12 + 4808, 0, 9, 1055424);
$l16 = ($l0 + 4296) & 0xFFFFFFFF;
F1720::run($l16, ($l12 + 4808) & 0xFFFFFFFF);
$t471 = namespace\__loadI32($l12 + 10160);
$l18 = (namespace\__loadI64($l12 + 10168));
F1198::run(($l12 + 56) & 0xFFFFFFFF, $l0, ($l12 + 8016) & 0xFFFFFFFF, (($l18 === 0)) ? 1299392 : $t471, $l18, $l3);
$l18 = (namespace\__loadI64($l12 + 72));
namespace\__storeI64($l12 + 4528, $l18);
$l36 = (namespace\__loadI64($l12 + 64));
namespace\__storeI64($l12 + 4520, $l36);
namespace\__storeI64($l12 + 4512, (namespace\__loadI64($l12 + 56)));
F1404::run($l16, $l20);
goto B1236;
B1237:
namespace\f854(($l12 + 11144) & 0xFFFFFFFF);
F1686::run(($l12 + 80) & 0xFFFFFFFF, $l16, $l49);
$l18 = (namespace\__loadI64($l12 + 96));
namespace\__storeI64($l12 + 4528, $l18);
$l36 = (namespace\__loadI64($l12 + 88));
namespace\__storeI64($l12 + 4520, $l36);
namespace\__storeI64($l12 + 4512, (namespace\__loadI64($l12 + 80)));
B1236:
namespace\__storeI64($l12 + 4376, (namespace\__loadI64($l12 + 4528)));
namespace\__storeI64($l12 + 4368, (namespace\__loadI64($l12 + 4520)));
namespace\__storeI64($l12 + 4360, (namespace\__loadI64($l12 + 4512)));
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l36) !== 0))) { goto B1552; }
if ((((namespace\__loadI64($l12 + 4376)) < 1))) { goto B1555; }
namespace\f64(($l12 + 4360) & 0xFFFFFFFF);
B1555:
namespace\f854(($l12 + 8016) & 0xFFFFFFFF);
goto B1125;
B1552:
namespace\__storeI32($l12 + 4860, (namespace\__loadI32($l12 + 11044)));
namespace\__storeI64($l12 + 4808, (namespace\__loadI64($l12 + 10568)));
namespace\__storeI64($l12 + 4816, (namespace\__loadI64($l12 + 10576)));
namespace\__storeI64($l12 + 4824, (namespace\__loadI64($l12 + 10584)));
$l16 = (namespace\__loadI328U($l12 + 11078));
$l9 = (namespace\__loadI328U($l12 + 11082));
$l7 = (namespace\__loadI328U($l12 + 11081));
$l49 = (namespace\__loadI328U($l12 + 11070));
$l26 = (namespace\__loadF64($l12 + 10824));
$l28 = (namespace\__loadF64($l12 + 10840));
$l37 = (namespace\__loadF64($l12 + 10848));
$l50 = (namespace\__loadI328U($l12 + 11057));
$l51 = (namespace\__loadI3216U($l12 + 11118));
namespace\__storeI328($l12 + 4867, (namespace\__loadI328U($l12 + 11071)));
namespace\__storeI3216($l12 + 4865, $l51);
namespace\__storeI328($l12 + 4864, $l50);
namespace\__storeI32($l12 + 4856, 0);
namespace\__storeF64($l12 + 4848, $l37);
namespace\__storeF64($l12 + 4840, $l28);
namespace\__storeF64($l12 + 4832, $l26);
namespace\__storeI328($l12 + 4871, $l49);
namespace\__storeI328($l12 + 4870, 0);
namespace\__storeI328($l12 + 4869, $l7);
namespace\__storeI328($l12 + 4868, 0);
namespace\__storeI64($l12 + 4808, 0);
namespace\__storeI64($l12 + 4816, 0);
namespace\__storeI328($l12 + 4824, 0);
namespace\__storeI328($l12 + 4872, $l16 | (($l9 << (1 & 31)) & 0xFFFFFFFF));
if (((((namespace\f888(($l12 + 4512) & 0xFFFFFFFF, 1244936)) & 1) === 0))) { goto B1606; }
$l18 = (namespace\__loadI64($l12 + 4376));
$l36 = (($l18 >> 56) & 255);
$l20 = (namespace\__loadI64($l12 + 4368));
$l16 = (int)(($l18 < -6917529027641081856));
if ((!namespace\__ltu64(1, (($l16) ? ($l36 & 30) : $l20)))) { goto B1606; }
namespace\__storeI32($l12 + 4172, 0);
namespace\__storeI64($l12 + 4184, (($l18 === 0)) ? 0 : -5764607523034234880);
$t504 = namespace\__loadI32($l12 + 4360);
namespace\__storeI32($l12 + 4168, ($l16) ? (($l12 + 4360) & 0xFFFFFFFF) : $t504);
$l18 = ($l16) ? ($l36 & 31) : $l20;
namespace\__storeI64($l12 + 4176, $l18);
namespace\f564(($l12 + 32) & 0xFFFFFFFF, ($l12 + 4168) & 0xFFFFFFFF, 0, (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1)), 0, 2988330775);
$l36 = (namespace\__loadI64($l12 + 32));
namespace\__storeI64($l12 + 4576, $l36);
$l18 = (namespace\__loadI64($l12 + 48));
namespace\__storeI64($l12 + 4592, $l18);
$l20 = (namespace\__loadI64($l12 + 40));
namespace\__storeI64($l12 + 4584, $l20);
namespace\__storeI64($l12 + 4504, $l18);
namespace\__storeI64($l12 + 4488, $l36);
namespace\__storeI64($l12 + 4496, $l20);
if ((($l18 > 0))) { goto B1638; }
if ((($l18 !== -5764607523034234880))) { goto B1637; }
B1638:
namespace\f73(($l12 + 4488) & 0xFFFFFFFF);
B1637:
if ((($l18 < 1))) { goto B1646; }
namespace\f64(($l12 + 4576) & 0xFFFFFFFF);
B1646:
$l7 = 1;
if ((((namespace\__loadI64($l12 + 4376)) >= 1))) { goto B1178; }
goto B1177;
B1606:
$l18 = (namespace\__loadI64($l12 + 4528));
namespace\__storeI64($l12 + 4504, $l18);
namespace\__storeI64($l12 + 4496, (namespace\__loadI64($l12 + 4520)));
namespace\__storeI64($l12 + 4488, (namespace\__loadI64($l12 + 4512)));
if ((($l18 > 0))) { goto B1180; }
if ((($l18 === -5764607523034234880))) { goto B1180; }
goto B1179;
B1185:
namespace\f48(1494165387, 6);
namespace\__trap();
B1184:
namespace\f48(1494165387, 34);
namespace\__trap();
B1183:
namespace\f48(1494165387, 173);
namespace\__trap();
B1182:
namespace\f48(1494165387, 307);
namespace\__trap();
B1181:
namespace\f45(1494165387, 356);
namespace\__trap();
B1180:
namespace\f73(($l12 + 4488) & 0xFFFFFFFF);
B1179:
$l7 = 0;
if ((((namespace\__loadI64($l12 + 4376)) < 1))) { goto B1177; }
B1178:
namespace\f64(($l12 + 4360) & 0xFFFFFFFF);
B1177:
$l16 = ($l12 + 4296) & 0xFFFFFFFF;
$l32 = -$l32;
namespace\__storeI64($l12 + 4568, (namespace\__loadI64($l12 + 4504)));
namespace\__storeI64($l12 + 4560, (namespace\__loadI64($l12 + 4496)));
namespace\__storeI64($l12 + 4552, (namespace\__loadI64($l12 + 4488)));
$t523 = namespace\__loadF64($l12 + 10840);
$t524 = namespace\__loadI328U($l12 + 11118);
$t525 = namespace\__loadI328U($l12 + 11119);
$l26 = (F1342::run($l1, $l10, ($l12 + 4552) & 0xFFFFFFFF, $l23, $t523, $t524, $t525));
if (((((F1376::run($l1, $l10, ($l12 + 4552) & 0xFFFFFFFF)) & 1) === 0))) { goto B1708; }
$l9 = $l10;
goto B1707;
B1708:
F120::run(($l12 + 4536) & 0xFFFFFFFF, ($l12 + 4552) & 0xFFFFFFFF, 0);
$l9 = $l10;
$t529 = namespace\__loadI32($l12 + 9968);
$t530 = namespace\__loadI64($l12 + 9976);
$t531 = namespace\__loadI3216U($l12 + 11028);
$t532 = namespace\__loadI328U($l12 + 11065);
$t533 = namespace\__loadI32($l12 + 4536);
$l49 = (F1223::run($l1, $l10, $t529, $t530, $t531, $t532, $t533));
if ((($l49 === $l10))) { goto B1707; }
$t536 = namespace\__loadF64($l12 + 10840);
$t537 = namespace\__loadI328U($l12 + 11118);
$t538 = namespace\__loadI328U($l12 + 11119);
$l26 = (F1342::run($l1, $l49, ($l12 + 4552) & 0xFFFFFFFF, $l23, $t536, $t537, $t538));
$l9 = $l49;
B1707:
namespace\__storeI64($l16 + 16, (namespace\__loadI64($l12 + 4568)));
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l12 + 4560)));
namespace\__storeI64($l16, (namespace\__loadI64($l12 + 4552)));
namespace\__storeI328($l12 + 4288, 0);
F1365::run(($l12 + 760) & 0xFFFFFFFF, ($l12 + 4288) & 0xFFFFFFFF, ($l12 + 4808) & 0xFFFFFFFF, 4294967295, 4294967295, $l9, $l26, $l24, $l32, $l22, ($l12 + 7984) & 0xFFFFFFFF, ($l12 + 3936) & 0xFFFFFFFF, 0, 0.0, 0.0);
if ((($l7 === 0))) { goto B1741; }
$t544 = namespace\__loadI32($l12 + 9968);
$t545 = namespace\__loadI64($l12 + 9976);
$t546 = namespace\__loadI3216U($l12 + 11028);
$t547 = namespace\__loadI328U($l12 + 11065);
$l10 = (F1223::run($l1, $l10, $t544, $t545, $t546, $t547, 32));
$t549 = namespace\__loadF64($l12 + 10840);
$t550 = namespace\__loadI328U($l12 + 11118);
$t551 = namespace\__loadI328U($l12 + 11119);
$l23 = (F1187::run($l1, $l10, 1244936, $l23, $t549, $t550, $t551));
$l26 = (namespace\__loadF64($l12 + 10848));
namespace\f854(($l12 + 8016) & 0xFFFFFFFF);
namespace\__storeI328($l12 + 4320, 1);
namespace\__store24($l12 + 4296, 0, 1, 1094620);
namespace\__storeI328($l12 + 4288, 1);
F1365::run(($l12 + 760) & 0xFFFFFFFF, ($l12 + 4288) & 0xFFFFFFFF, ($l12 + 4808) & 0xFFFFFFFF, 4294967295, 4294967295, $l10, $l23 + $l26, $l24, $l32, $l22, ($l12 + 7984) & 0xFFFFFFFF, ($l12 + 3936) & 0xFFFFFFFF, 0, 0.0, 0.0);
goto B1125;
B1741:
namespace\f854(($l12 + 8016) & 0xFFFFFFFF);
B1125:
$l22 = (namespace\__loadF64($l12 + 4048));
$l23 = (namespace\__loadF64($l12 + 4040));
$l24 = (namespace\__loadF64($l12 + 4032));
$l32 = (namespace\__loadF64($l12 + 4024));
F1214::run(($l12 + 16) & 0xFFFFFFFF, $l32);
namespace\__storeI64($l12 + 448, 0);
namespace\__storeI64($l12 + 456, 0);
namespace\__storeI328($l12 + 447, 0);
namespace\__storeF64($l12 + 472, (namespace\__loadF64($l12 + 24)));
namespace\__storeF64($l12 + 464, (namespace\__loadF64($l12 + 16)));
namespace\__storeI328($l12 + 446, (int)(((namespace\__loadI64($l12 + 792)) !== 0)));
if ((($l33 === 0))) { goto B1787; }
F1197::run($l0, $l1, $l3, 1, ($l12 + 3936) & 0xFFFFFFFF, $l25, $l31, $l30, ($l12 + 728) & 0xFFFFFFFF, ($l12 + 760) & 0xFFFFFFFF, ($l12 + 784) & 0xFFFFFFFF, ($l12 + 736) & 0xFFFFFFFF, ($l12 + 464) & 0xFFFFFFFF, ($l12 + 448) & 0xFFFFFFFF, ($l12 + 447) & 0xFFFFFFFF, ($l12 + 446) & 0xFFFFFFFF, $l40);
B1787:
$l10 = 4294967295;
$t562 = namespace\__loadI64($l0 + 2648);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t562 ^ \PHP_INT_MIN)))) { goto B1793; }
$l10 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 2640)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B1793:
if ((($l21 === 0))) { goto B1804; }
$t567 = namespace\__loadI328U($l0 + 4698);
$t568 = namespace\__loadI32($l0 + 4640);
$l16 = ($t567 & ((int)(($t568 === 0)))) & ((int)(($l34 === 1)));
goto B1803;
B1804:
$l9 = 0;
$t569 = namespace\__loadI64($l0 + 2432);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t569 ^ \PHP_INT_MIN)))) { goto B1813; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1813:
$t573 = namespace\__loadI64($l0 + 736);
if (((($l9 ^ \PHP_INT_MIN) < ($t573 ^ \PHP_INT_MIN)))) { goto B1821; }
namespace\f48(112975615, 893);
namespace\__trap();
B1821:
$l16 = 0;
$l1 = ((namespace\__loadI32($l2)) + ((($l15 * 704) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l1 + 4294967287) & 0xFFFFFFFF))) === 0))) { goto B1803; }
if ((((namespace\__loadI64((($l1 + 4294966912) & 0xFFFFFFFF))) !== 0))) { goto B1803; }
if ((($l34 !== 1))) { goto B1803; }
$l16 = 0;
$l0 = ((namespace\__loadI32($l0 + 728)) + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l0 + 3036)))) { goto B1802; }
if (((namespace\__loadI328U((($l0 + 1488) & 0xFFFFFFFF))))) { goto B1802; }
if (((((int)(((namespace\f253(($l0 + 1544) & 0xFFFFFFFF, -1.0)) <= (0.0)))) === 0))) { goto B1802; }
if ((((namespace\__loadI328U($l0 + 3084)) === 2))) { goto B1802; }
if (((namespace\__loadI328U($l0 + 3038)))) { goto B1802; }
if (((F169::run($l0)) & 1)) { goto B1802; }
if (((((int)(((namespace\__loadF64($l0 + 2792)) >= (0.999)))) === 0))) { goto B1802; }
if ((((namespace\__loadI64((($l0 + 1936) & 0xFFFFFFFF))) !== 0))) { goto B1802; }
$l16 = (int)(((namespace\__loadI328U($l0 + 3044)) === 0));
goto B1802;
B1803:
if ((((1 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { goto B1801; }
B1802:
$l8 = 0.0;
if (($l21 | $l27)) { goto B1801; }
$l8 = (namespace\__loadF64((((((namespace\__loadI32($l2)) + ((($l15 * 704) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967176) & 0xFFFFFFFF)));
B1801:
F1214::run($l12, $l23);
namespace\__storeI64($l12 + 416, (namespace\__loadI64($l12 + 3936)));
namespace\__storeI64($l12 + 424, (namespace\__loadI64($l12 + 3944)));
namespace\__storeI64($l12 + 432, (namespace\__loadI64($l12 + 3952)));
$l9 = (namespace\__loadI328U($l12 + 446));
$l27 = (namespace\__loadI328U($l12 + 447));
$l25 = (namespace\__loadF64($l12 + 728));
$l31 = (namespace\__loadF64($l12));
$l30 = (namespace\__loadF64($l12 + 8));
$l0 = (F68::run($l2, 704, 225951231));
namespace\__copy($__bloodpdfEngineM, $l0, ($l12 + 3960) & 0xFFFFFFFF, 208);
namespace\__storeF64($l0 + 232, $l22);
namespace\__storeF64($l0 + 224, $l23);
namespace\__storeF64($l0 + 216, $l24);
namespace\__storeF64($l0 + 208, $l32);
namespace\__storeI64($l0 + 240, (namespace\__loadI64($l12 + 416)));
namespace\__storeI64($l0 + 248, (namespace\__loadI64($l12 + 424)));
namespace\__storeI64($l0 + 256, (namespace\__loadI64($l12 + 432)));
namespace\__storeI64($l0 + 264, (namespace\__loadI64($l12 + 784)));
namespace\__storeI64($l0 + 272, (namespace\__loadI64($l12 + 792)));
namespace\__storeI64($l0 + 280, (namespace\__loadI64($l12 + 800)));
namespace\__storeI64($l0 + 288, (namespace\__loadI64($l12 + 760)));
namespace\__storeI64($l0 + 296, (namespace\__loadI64($l12 + 768)));
namespace\__storeI64($l0 + 304, (namespace\__loadI64($l12 + 776)));
namespace\__storeI64($l0 + 328, (namespace\__loadI64($l12 + 752)));
namespace\__storeI64($l0 + 320, (namespace\__loadI64($l12 + 744)));
namespace\__storeI64($l0 + 312, (namespace\__loadI64($l12 + 736)));
namespace\__fill($__bloodpdfEngineM, ($l0 + 336) & 0xFFFFFFFF, 0, 96);
namespace\__storeF64($l0 + 456, $l30);
namespace\__storeF64($l0 + 448, $l31);
namespace\__storeI64($l0 + 480, 0);
namespace\__storeI64($l0 + 488, 0);
namespace\__storeI64($l0 + 496, 0);
namespace\__storeI64($l0 + 504, 0);
namespace\__storeI64($l0 + 544, $l35);
namespace\__storeI64($l0 + 536, $l14);
namespace\__storeI64($l0 + 528, $l19);
namespace\__storeF64($l0 + 520, $l5);
namespace\__storeF64($l0 + 512, $l4);
namespace\__storeI64($l0 + 440, (namespace\__loadI64($l12 + 472)));
namespace\__storeI64($l0 + 432, (namespace\__loadI64($l12 + 464)));
namespace\__storeI64($l0 + 464, (namespace\__loadI64($l12 + 448)));
namespace\__storeI64($l0 + 472, (namespace\__loadI64($l12 + 456)));
namespace\__storeI64($l0 + 568, 0);
namespace\__storeI64($l0 + 560, 0);
namespace\__storeI64($l0 + 552, 0);
namespace\__storeF64($l0 + 584, $l8);
namespace\__storeF64($l0 + 576, $l25);
namespace\__fill($__bloodpdfEngineM, ($l0 + 592) & 0xFFFFFFFF, 0, 48);
namespace\__storeI32($l0 + 682, 0);
namespace\__storeI328($l0 + 681, $l27);
namespace\__storeI328($l0 + 680, $l9);
namespace\__storeI32($l0 + 676, $l13);
namespace\__storeI32($l0 + 672, $l29);
namespace\__storeI32($l0 + 668, $l39);
namespace\__storeI32($l0 + 664, $l45);
namespace\__storeI32($l0 + 660, 0);
namespace\__storeI32($l0 + 656, $l10);
namespace\__storeI32($l0 + 652, $l6);
namespace\__storeI32($l0 + 648, $l41);
namespace\__storeI32($l0 + 644, $l44);
namespace\__storeI32($l0 + 640, $l3);
namespace\__storeI328($l0 + 686, 0);
namespace\__storeI328($l0 + 700, 0);
namespace\__storeI3216($l0 + 698, 0);
namespace\__storeI328($l0 + 697, $l43);
namespace\__storeI328($l0 + 696, 0);
namespace\__storeI328($l0 + 695, $l16);
namespace\__storeI328($l0 + 694, $l38 & 1);
namespace\__storeI32($l0 + 690, 0);
namespace\__storeI328($l0 + 689, $l46 & 1);
namespace\__storeI328($l0 + 688, $l11 & 1);
namespace\__storeI328($l0 + 687, $l42);
B41:
$__bloodpdfEngineG0 = ($l12 + 14272) & 0xFFFFFFFF;
}
}
