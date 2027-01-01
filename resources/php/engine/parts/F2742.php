<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2742 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F2743::run($l2, $l0, $l1);
$t0 = __loadF64($l2);
$t1 = __loadF64($l2 + 8);
$t2 = F2744::run((\unpack('q', \pack('e', ($l1 + (6755399441055744.0))))[1]) & 3, $t0, $t1);
$l1 = $t2;
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l1;
}
}
