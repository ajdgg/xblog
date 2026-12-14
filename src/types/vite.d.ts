// 声明 SCSS 模块
declare module '*.scss' {
  const content: Record<string, string>
  export default content
}

// 如果使用了 CSS Modules
declare module '*.module.scss' {
  const classes: Record<string, string>
  export default classes
}

// 声明其他样式文件
declare module '*.css' {
  const content: Record<string, string>
  export default content
}

declare module '*.sass' {
  const content: Record<string, string>
  export default content
}