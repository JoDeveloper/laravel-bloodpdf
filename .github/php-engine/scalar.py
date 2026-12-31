from pathlib import Path
import re
s=Path("pre.ll").read_text().replace('+simd128','-simd128').replace('"target-cpu"="generic"','"target-cpu"="mvp"')
s=re.sub(r'^declare .*@llvm.wasm.(swizzle|dot|bitmask|alltrue|anytrue).*$', '',s,flags=re.M)
for name in ['dot','anytrue','alltrue','bitmask','swizzle']:
    s=s.replace('@llvm.wasm.'+name,'@scalar_'+name)
s+="""
define internal <4 x i32> @scalar_dot(<8 x i16> %x, <8 x i16> %y) {
  %a = sext <8 x i16> %x to <8 x i32>
  %b = sext <8 x i16> %y to <8 x i32>
  %products = mul <8 x i32> %a, %b
  %even = shufflevector <8 x i32> %products, <8 x i32> poison, <4 x i32> <i32 0, i32 2, i32 4, i32 6>
  %odd = shufflevector <8 x i32> %products, <8 x i32> poison, <4 x i32> <i32 1, i32 3, i32 5, i32 7>
  %sums = add <4 x i32> %even, %odd
  ret <4 x i32> %sums
}
define internal i32 @scalar_anytrue.v16i8(<16 x i8> %x) {
  %bits = bitcast <16 x i8> %x to i128
  %cmp = icmp ne i128 %bits, 0
  %r = zext i1 %cmp to i32
  ret i32 %r
}
define internal i32 @scalar_alltrue.v16i8(<16 x i8> %x) {
  %cmp = icmp eq <16 x i8> %x, zeroinitializer
  %bits = bitcast <16 x i1> %cmp to i16
  %test = icmp eq i16 %bits, 0
  %r = zext i1 %test to i32
  ret i32 %r
}
define internal i32 @scalar_bitmask.v16i8(<16 x i8> %x) {
  %cmp = icmp slt <16 x i8> %x, zeroinitializer
  %bits = bitcast <16 x i1> %cmp to i16
  %r = zext i16 %bits to i32
  ret i32 %r
}
define internal <16 x i8> @scalar_swizzle(<16 x i8> %x, <16 x i8> %y) {
"""
v="zeroinitializer"
for i in range(16):
    s+=f"""  %idx{i} = extractelement <16 x i8> %y, i32 {i}
  %ok{i} = icmp ult i8 %idx{i}, 16
  %elem{i} = extractelement <16 x i8> %x, i8 %idx{i}
  %val{i} = select i1 %ok{i}, i8 %elem{i}, i8 0
  %v{i} = insertelement <16 x i8> {v}, i8 %val{i}, i32 {i}
"""
    v=f"%v{i}"
s+="  ret <16 x i8> %v15\n}\n"
Path("scalar.ll").write_text(s)
