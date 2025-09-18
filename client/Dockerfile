FROM node:20

WORKDIR /app

# Копируем package.json и устанавливаем зависимости
COPY package*.json ./
RUN npm install --production

# Копируем остальной код
COPY . .

EXPOSE 3000

CMD ["node", "server.js"]
