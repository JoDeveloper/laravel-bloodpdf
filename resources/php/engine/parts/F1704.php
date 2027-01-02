<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1704 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
if ((((($l1 + 4294967264) & 0xFFFFFFFF) < 95))) { goto B8; }
if ((((($l1 + 4294967136) & 0xFFFFFFFF) < 96))) { goto B8; }
$l2 = 42;
if ((($l1 === 10004))) { goto B7; }
$l2 = 63;
if ((($l1 > 65535))) { goto B7; }
$l3 = 4294967295;
$l4 = 1222008;
$l5 = 35;
$l6 = $l1 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B7; }
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l1 = (namespace\__loadI3216U($l4));
$l4 = ($l4 + 2) & 0xFFFFFFFF;
if ((($l1 !== $l6))) { continue 1; }
break;
}
$l1 = (namespace\__loadI328U((($l3 + 1222078) & 0xFFFFFFFF)));
B8:
$l4 = $l1 & 255;
if ((((($l4 + 4294967256) & 0xFFFFFFFF) < 2))) { goto B41; }
if ((($l4 === 92))) { goto B41; }
if (((((($l1 + 4294967169) & 0xFFFFFFFF) & 255) < 161))) { goto B40; }
goto B39;
B41:
namespace\f95($l0, 92);
goto B39;
B40:
namespace\f95($l0, 92);
namespace\f95($l0, (($l1 & 192) >> (6 & 31)) | 48);
namespace\f95($l0, (($l1 >> (3 & 31)) & 7) | 48);
$l2 = ($l1 & 7) | 48;
goto B7;
B39:
$l2 = $l1;
B7:
namespace\f95($l0, $l2);
}
}
