FROM node:22-alpine AS build
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY tsconfig.json server.ts ./
COPY rwggm/frontend ./rwggm/frontend
RUN npm run build

FROM node:22-alpine
ENV NODE_ENV=production
WORKDIR /app
COPY package*.json ./
RUN npm install --omit=dev
COPY --from=build /app/dist ./dist
COPY rwggm/frontend ./rwggm/frontend
EXPOSE 8080
CMD ["npm", "start"]
